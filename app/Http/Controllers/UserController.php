<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private const ROLES = [
        'administrator',
        'pegawai',
        'customer',
    ];

    public function index(Request $request)
    {
        Gate::authorize('manage users');

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'string', Rule::in(self::ROLES)],
        ]);

        $search = $validated['search'] ?? '';
        $role = $validated['role'] ?? '';
        $roles = self::ROLES;

        $users = User::with('roles')
            ->select('id', 'name', 'email', 'created_at')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($role !== '', function ($query) use ($role) {
                $query->role($role);
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->appends($validated);

        return view('users.index', compact(
            'users',
            'search',
            'role',
            'roles'
        ));
    }

    public function create()
    {
        Gate::authorize('manage users');
        Gate::authorize('manage roles');

        $roles = self::ROLES;

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        Gate::authorize('manage users');
        Gate::authorize('manage roles');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(12),
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Password tidak boleh melebihi 72 byte.');
                    }
                },
            ],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole($validated['role']);

            return $user;
        });

        Log::info('Pengguna baru berhasil dibuat.', [
            'actor_id' => $request->user()->id,
            'user_id' => $user->id,
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        Gate::authorize('manage users');
        Gate::authorize('manage roles');

        $roles = self::ROLES;

        $user->load('roles');

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('manage users');
        Gate::authorize('manage roles');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'role' => [
                'required',
                'string',
                Rule::in(self::ROLES),
            ],
        ]);

        $actorId = $request->user()->id;

        $previousRoles = DB::transaction(function () use (
            $validated,
            $user,
            $actorId
        ) {
            Role::where('name', 'administrator')
                ->where('guard_name', 'web')
                ->lockForUpdate()
                ->firstOrFail();

            $actor = User::findOrFail($actorId);

            abort_unless(
                $actor->hasRole('administrator')
                    && $actor->can('manage users')
                    && $actor->can('manage roles'),
                403
            );

            $target = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousRoles = $target->getRoleNames()->toArray();

            if (
                $actorId === $target->id
                && $previousRoles !== [$validated['role']]
            ) {
                throw ValidationException::withMessages([
                    'role' => 'Anda tidak dapat mengubah role akun sendiri.',
                ]);
            }

            if (
                $target->hasRole('administrator')
                && $validated['role'] !== 'administrator'
                && User::role('administrator')->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'role' => 'Administrator terakhir tidak dapat diubah role-nya.',
                ]);
            }

            $target->name = $validated['name'];

            if ($target->email !== $validated['email']) {
                $target->email = $validated['email'];
                $target->email_verified_at = null;
            }

            $target->save();

            $target->syncRoles([$validated['role']]);

            return $previousRoles;
        });

        Log::info('Data pengguna berhasil diperbarui.', [
            'actor_id' => $actorId,
            'user_id' => $user->id,
            'previous_roles' => $previousRoles,
            'new_role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        Gate::authorize('manage users');
        Gate::authorize('manage roles');

        $actorId = $request->user()->id;

        $deletedRoles = DB::transaction(function () use (
            $user,
            $actorId
        ) {
            Role::where('name', 'administrator')
                ->where('guard_name', 'web')
                ->lockForUpdate()
                ->firstOrFail();

            $actor = User::findOrFail($actorId);

            abort_unless(
                $actor->hasRole('administrator')
                    && $actor->can('manage users')
                    && $actor->can('manage roles'),
                403
            );

            $target = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($actorId === $target->id) {
                throw ValidationException::withMessages([
                    'user' => 'Anda tidak dapat menghapus akun sendiri.',
                ]);
            }

            if (
                $target->hasRole('administrator')
                && User::role('administrator')->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'user' => 'Administrator terakhir tidak dapat dihapus.',
                ]);
            }

            $deletedRoles = $target->getRoleNames()->toArray();

            $target->syncRoles([]);
            $target->syncPermissions([]);

            if (!$target->delete()) {
                throw ValidationException::withMessages([
                    'user' => 'Pengguna gagal dihapus.',
                ]);
            }

            return $deletedRoles;
        });

        Log::info('Pengguna berhasil dihapus.', [
            'actor_id' => $actorId,
            'user_id' => $user->id,
            'deleted_roles' => $deletedRoles,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
