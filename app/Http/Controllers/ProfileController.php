<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validateWithBag('profilePhoto', [
            'profile_photo' => [
                'bail',
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=2000,max_height=2000',
            ],
        ]);

        $userId = $request->user()->id;

        try {
            $newPhoto = $request->file('profile_photo')
                ->store('profiles', 'public');
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'profile_photo' => 'Foto profil gagal disimpan.',
            ])->errorBag('profilePhoto');
        }

        if ($newPhoto === false) {
            throw ValidationException::withMessages([
                'profile_photo' => 'Foto profil gagal disimpan.',
            ])->errorBag('profilePhoto');
        }

        try {
            $oldPhoto = DB::transaction(function () use (
                $userId,
                $newPhoto
            ) {
                $user = User::whereKey($userId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldPhoto = $user->profile_photo;

                $user->profile_photo = $newPhoto;
                $user->save();

                return $oldPhoto;
            });
        } catch (Throwable $exception) {
            User::deleteProfilePhotoFile($newPhoto);

            throw $exception;
        }

        if ($oldPhoto !== $newPhoto) {
            User::deleteProfilePhotoFile($oldPhoto);
        }

        Log::info(
            $oldPhoto
                ? 'Foto profil berhasil diperbarui.'
                : 'Foto profil berhasil diunggah.',
            [
                'actor_id' => $userId,
                'user_id' => $userId,
            ]
        );

        return Redirect::route('profile.edit')
            ->with('status', 'profile-photo-updated');
    }

    public function destroyPhoto(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;

        $oldPhoto = DB::transaction(function () use ($userId) {
            $user = User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            $oldPhoto = $user->profile_photo;

            $user->profile_photo = null;
            $user->save();

            return $oldPhoto;
        });

        User::deleteProfilePhotoFile($oldPhoto);

        if ($oldPhoto) {
            Log::info('Foto profil berhasil dihapus.', [
                'actor_id' => $userId,
                'user_id' => $userId,
            ]);
        }

        return Redirect::route('profile.edit')
            ->with('status', 'profile-photo-deleted');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $userId = $request->user()->id;

        $deletedRoles = DB::transaction(function () use ($userId) {
            Role::where('name', 'administrator')
                ->where('guard_name', 'web')
                ->lockForUpdate()
                ->firstOrFail();

            $user = User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $user->hasRole('administrator')
                && User::role('administrator')->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'password' => 'Administrator terakhir tidak dapat menghapus akunnya.',
                ])->errorBag('userDeletion');
            }

            $deletedRoles = $user->getRoleNames()->toArray();

            $user->syncRoles([]);
            $user->syncPermissions([]);

            if (!$user->delete()) {
                throw ValidationException::withMessages([
                    'password' => 'Akun gagal dihapus.',
                ])->errorBag('userDeletion');
            }

            return $deletedRoles;
        });

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('Pengguna menghapus akun sendiri melalui profil.', [
            'actor_id' => $userId,
            'user_id' => $userId,
            'deleted_roles' => $deletedRoles,
        ]);

        return Redirect::to('/');
    }
}
