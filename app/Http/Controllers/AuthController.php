<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Mengarahkan berdasarkan role
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/kamar'); 
            }
            return redirect()->intended('/reservasi'); 
        }
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function showRegister() {
        return view('regis_form');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'customer',
            ]);

            Auth::login($user);

            // Arahkan ke rute profil yang sudah kita buat
            return redirect()->route('profil.create');
            
        } catch (\Exception $e) {
            Log::error('Gagal Registrasi: ' . $e->getMessage());
            return back()->withInput()->withErrors(['email' => 'Terjadi kesalahan sistem.']);
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}