<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function create() 
    {
        // Cek apakah user sudah punya profil, supaya tidak isi 2x
        $existingProfile = DB::table('customer')->where('user_id', Auth::id())->first();
        if ($existingProfile) {
            return redirect()->route('reservasi.index')->with('info', 'Profil Anda sudah lengkap.');
        }

        return view('customer.lengkapi_profil');
    }

    public function store(Request $request) 
    {
        $id_login = Auth::id(); 

        if (!$id_login) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_telepon'    => 'required|string|max:20',
            'email'         => 'required|email',
            'alamat'        => 'required|string',
        ]);

        // Menggunakan updateOrInsert agar lebih aman jika terjadi error duplikasi
        DB::table('customer')->updateOrInsert(
            ['user_id' => $id_login], // Cek berdasarkan user_id
            [
                'nama'    => $request->nama_customer,
                'no_telp' => $request->no_telepon,
                'email'   => $request->email,
                'alamat'  => $request->alamat,
            ]
        );
        
        return redirect()->route('reservasi.index')->with('success', 'Profil berhasil disimpan!');
    }
}