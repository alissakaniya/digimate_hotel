<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class KamarController extends Controller
{
    // TAMBAHKAN FUNGSI INI DI SINI
    public function landing() {
        // Ambil semua data kamar dari database
        $kamars = Kamar::all(); 
        
        // Kirim data tersebut ke view 'landing'
        return view('landing', compact('kamars')); 
    }

    public function katalog() {
        $kamars = Kamar::all(); 
        // Sesuaikan nama view-nya, apakah 'katalog_kamar' atau 'customer.kamar_katalog'
        return view('kamar_katalog', compact('kamars')); 
    }

    private function checkAdmin() {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak!');
        }
        return null;
    }

    public function index() {
        $check = $this->checkAdmin(); if ($check) return $check;
        $kamars = Kamar::all();
        return view('data_kamar', compact('kamars'));
    }

    // ... (fungsi lainnya tetap sama seperti punya kamu sebelumnya)
    public function create() {
        $check = $this->checkAdmin(); if ($check) return $check;
        return view('insert_data_kamar');
    }

    public function store(Request $request) {
        $check = $this->checkAdmin(); if ($check) return $check;
        
        $request->validate([
            'nama_kamar' => 'required',
            'jenis' => 'required',
            'lokasi' => 'required',
            'harga' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = $filename;
        }
        
        Kamar::create($data);
        return redirect('/kamar')->with('success', 'Kamar berhasil ditambah!');
    }

    public function edit($id) {
        $check = $this->checkAdmin(); if ($check) return $check;
        $kamar = Kamar::findOrFail($id);
        return view('edit_kamar', compact('kamar'));
    }

    public function update(Request $request, $id) {
        $check = $this->checkAdmin(); if ($check) return $check;
        
        $kamar = Kamar::findOrFail($id);
        
        $request->validate([
            'nama_kamar' => 'required',
            'jenis' => 'required',
            'lokasi' => 'required',
            'harga' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('foto')) {
            if ($kamar->foto && File::exists(public_path('uploads/'.$kamar->foto))) {
                File::delete(public_path('uploads/'.$kamar->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = $filename;
        }
        
        $kamar->update($data);
        return redirect('/kamar')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id) {
        $check = $this->checkAdmin(); if ($check) return $check;
        $kamar = Kamar::findOrFail($id);
        if ($kamar->foto && File::exists(public_path('uploads/'.$kamar->foto))) {
            File::delete(public_path('uploads/'.$kamar->foto));
        }
        $kamar->delete();
        return redirect('/kamar')->with('success', 'Data berhasil dihapus!');
    }
}