<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * TAMPILKAN HALAMAN REGISTER
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * PROSES REGISTER
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'kelas' => 'required',
            
        ], [
            'email.unique' => 'Email sudah digunakan 😢',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sama',
            'kelas.required' => 'Kelas wajib diisi',

        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // ✅ lebih proper
            'role' => 'peserta',
            'status' => 'pending',
            'kelas' => $request->kelas,
        ]);

        return redirect('/register/success')
            ->with('success', 'Registrasi berhasil! Tunggu ACC admin ya 🎉');
    }
}