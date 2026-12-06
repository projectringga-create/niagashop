<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->hasRole('administrator')) {
            return view('dashboard.administrator');
        }

        if ($user->hasRole('pegawai')) {
            return view('dashboard.pegawai');
        }

        if ($user->hasRole('customer')) {
            return view('dashboard.customer');
        }

        abort(403, 'Anda tidak memiliki akses ke dashboard.');
    }
}
