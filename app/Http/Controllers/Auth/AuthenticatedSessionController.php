<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * TAMPILKAN HALAMAN LOGIN
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * PROSES LOGIN
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // =========================
            // 🔥 ROLE BASED REDIRECT
            // =========================

            // ADMIN
            if ($user->role === 'admin') {
                return redirect('/admin');
            }

            // JURI
            if ($user->role === 'juri') {
                return redirect('/juri');
            }

            // PESERTA
            if ($user->role === 'peserta') {

                // ❌ Ditolak
                if ($user->status === 'rejected') {
                return redirect('/rejected');
            }

                // ⏳ Belum di-ACC
                if ($user->status === 'pending') {
                    return redirect('/waiting');
                }

                // ✅ Sudah ACC → masuk dashboard user
                if ($user->status === 'accepted') {
                    return redirect('/dashboard-user');
                }
            }

            // fallback
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    /**
     * LOGOUT
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}