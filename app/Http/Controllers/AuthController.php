<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi user.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $roleName = $user->role ? $user->role->name : 'Pengguna';

            return redirect()->intended(route('dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name}! Anda login sebagai {$roleName}.");
        }

        return back()->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Kombinasi email dan password tidak sesuai dengan catatan kami.']);
    }

    /**
     * Quick login helper untuk kemudahan demo / pengujian antar role.
     */
    public function quickLogin(string $role): RedirectResponse
    {
        $user = User::whereHas('role', function ($q) use ($role) {
            $q->where('slug', $role);
        })->first();

        if (! $user) {
            return redirect()->route('login')->with('error', "User dengan role {$role} tidak ditemukan.");
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', "Berhasil beralih akun sebagai {$user->name} ({$user->role->name}).");
    }

    /**
     * Logout user.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem.');
    }
}
