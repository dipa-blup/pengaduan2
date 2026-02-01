<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Method untuk menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Method untuk proses login - DI SINI $request VALID
    public function login(Request $request)
    {
        // $request tersedia karena ada parameter Request $request
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    // Method untuk menampilkan form register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Method untuk proses registrasi - DI SINI $request VALID
    public function register(Request $request)
    {
        // $request tersedia karena ada parameter Request $request
        $validated = $request->validate([
            'nisn' => 'required|string|max:20|unique:users',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'kelas' => 'required|string|max:10',
        ]);

        $user = User::create([
            'nisn' => $validated['nisn'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'kelas' => $validated['kelas'],
            'role' => 'siswa'
        ]);

        Auth::login($user);

        return redirect()->route('student.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang ' . $user->name);
    }

    // Method untuk logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }