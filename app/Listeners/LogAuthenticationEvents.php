<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Log;

class LogAuthenticationEvents
{
    public function handleFailed(Failed $event): void
    {
        Log::warning('Autentikasi gagal.', [
            'guard' => $event->guard,
            'ip_address' => request()->ip(),
            'reason' => 'invalid_credentials',
        ]);
    }

    public function handleLockout(Lockout $event): void
    {
        Log::warning('Percobaan login dibatasi.', [
            'ip_address' => $event->request->ip(),
            'reason' => 'rate_limit_exceeded',
        ]);
    }

    public function handleLogin(Login $event): void
    {
        Log::info('Autentikasi berhasil.', [
            'actor_id' => $event->user->getAuthIdentifier(),
            'guard' => $event->guard,
            'ip_address' => request()->ip(),
        ]);
    }

    public function handleLogout(Logout $event): void
    {
        Log::info('Pengguna berhasil logout.', [
            'actor_id' => $event->user?->getAuthIdentifier(),
            'guard' => $event->guard,
            'ip_address' => request()->ip(),
        ]);
    }
}
