<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Activity;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAdmins = User::where('role', 'admin')->count();
        $totalSuperAdmins = User::where('role', 'super_admin')->count();

        // Ambil semua akun pengguna
        $users = User::with('activities')->orderBy('created_at', 'desc')->get();

        // Ambil 30 log aktivitas terbaru seluruh admin & super admin
        $activities = Activity::with('user')->orderBy('created_at', 'desc')->take(30)->get();

        // Ambil seluruh pengaturan global (key => value)
        $settings = Setting::getAllKeyed();

        return view('superadmin.dashboard', compact(
            'totalAdmins',
            'totalSuperAdmins',
            'users',
            'activities',
            'settings'
        ));
    }
}