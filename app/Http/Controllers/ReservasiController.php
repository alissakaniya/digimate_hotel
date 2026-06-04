<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    // Fungsi untuk menampilkan halaman reservasi
    public function index() {
        $kamars = Kamar::all();
        $priceList = Kamar::limit(5)->get();
        return view('reservasi_form', compact('kamars', 'priceList'));
    }

    // Fungsi untuk memproses data dari form
    public function store(Request $request) {
        // 1. Validasi data (pastikan 'nama' dan 'telephone' ada di form)
        $data = $request->validate([
            'id_kamar' => 'required',
            'nama' => 'required',
            'telephone' => 'required',
            'tanggal_check_in' => 'required|date',
            'tanggal_check_out' => 'required|date',
        ]);

        // 2. Simpan ke database sesuai struktur tabel 'pemesanan'
        $reservasi = Reservasi::create([
            'id_kamar' => $data['id_kamar'],
            'id_customer' => Auth::id(), // Mengambil ID user yang login
            'nama_customer' => $data['nama'],
            'no_telepon' => $data['telephone'],
            'tanggal_check_in' => $data['tanggal_check_in'],
            'tanggal_check_out' => $data['tanggal_check_out'],
        ]);

        // 3. Arahkan ke halaman pembayaran dengan membawa ID pesanan
        return redirect()->route('payment.show', ['id' => $reservasi->id_pemesanan]);
    }
}