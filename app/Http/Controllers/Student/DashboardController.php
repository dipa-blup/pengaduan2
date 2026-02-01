<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $aspirations = Aspiration::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(5);
        
        $totalAspirations = Aspiration::where('user_id', $user->id)->count();
        $completedAspirations = Aspiration::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->count();
        
        return view('student.dashboard', compact(
            'user',
            'aspirations',
            'totalAspirations',
            'completedAspirations'
        ));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('student.profile', compact('user'));
    }
}