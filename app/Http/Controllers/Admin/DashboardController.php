<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Aspiration;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAspirations = Aspiration::count();
        $completedAspirations = Aspiration::where('status', 'selesai')->count();
        $pendingAspirations = Aspiration::where('status', 'pending')->count();
        $totalStudents = User::where('role', 'siswa')->count();
        $recentAspirations = Aspiration::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalAspirations',
            'completedAspirations',
            'pendingAspirations',
            'totalStudents',
            'recentAspirations'
        ));
    }
}