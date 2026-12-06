<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;
use Throwable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(function (User $user) {
            $path = $user->profile_photo;

            if (!$path) {
                return;
            }

            $user->getConnection()->afterCommit(function () use ($path) {
                self::deleteProfilePhotoFile($path);
            });
        });
    }

    public function profileInitials(): string
    {
        return collect(preg_split('/\s+/u', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }

    public static function deleteProfilePhotoFile(?string $path): void
    {
        if (
            !$path
            || preg_match('/\Aprofiles\/[A-Za-z0-9]+\.(?:jpe?g|png|webp)\z/i', $path) !== 1
        ) {
            return;
        }

        try {
            if (!Storage::disk('public')->delete($path)) {
                Log::warning('File foto profil gagal dihapus.');
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
