<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'siswa')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        if ($user->role === 'siswa') {
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', 'Siswa berhasil dihapus.');
        }
        
        return redirect()->back()->with('error', 'Tidak dapat menghapus admin.');
    }
}