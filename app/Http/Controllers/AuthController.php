<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Feature;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('map.index');
        }

        // Data untuk landing page (jumlah feature & user)
        $stats = [
            'points'   => Feature::where('type', 'point')->count(),
            'lines'    => Feature::where('type', 'line')->count(),
            'polygons' => Feature::where('type', 'polygon')->count(),
            'users'    => User::count(),
        ];

        return view('auth.login', compact('stats'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('map.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Kirim data statistik ke halaman logout
        $stats = [
            'points'   => Feature::where('type', 'point')->count(),
            'lines'    => Feature::where('type', 'line')->count(),
            'polygons' => Feature::where('type', 'polygon')->count(),
            'users'    => User::count(),
        ];

        return view('auth.logout', compact('stats'));
    }

    public function showRegister()
    {
    if (Auth::check()) {
        return redirect()->route('map.index');
    }
    return view('auth.register');
    }

    public function register(Request $request)
    {
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ], [
        'name.required'      => 'Nama wajib diisi.',
        'email.required'     => 'Email wajib diisi.',
        'email.unique'       => 'Email sudah digunakan.',
        'password.required'  => 'Kata sandi wajib diisi.',
        'password.min'       => 'Kata sandi minimal 6 karakter.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => 'user',
    ]);

    Auth::login($user);

    return redirect()->route('map.index');
    }
}
