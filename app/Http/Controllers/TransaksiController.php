<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    private function ambilData($id) {
    // 1. Ambil data utama dari tabel pembayaran
    $pembayaran = DB::table('pembayaran')->where('id_pembayaran', $id)->first();
    
    // Jika tidak ada data pembayaran sama sekali, baru kita kembalikan null
    if (!$pembayaran) return null;

    // 2. Ambil data pemesanan (menggunakan id_pemesanan dari tabel pembayaran)
    $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $pembayaran->id_pemesanan)->first();
    
    if ($pemesanan) {
        $pembayaran->tanggal_check_in = $pemesanan->tanggal_check_in;
        $pembayaran->tanggal_check_out = $pemesanan->tanggal_check_out;
        
        // 3. Ambil data kamar
        $kamar = DB::table('kamar')->where('id_kamar', $pemesanan->id_kamar)->first();
        $pembayaran->kamar = $kamar ? $kamar->jenis : '-';
        
        // 4. Ambil data customer (Perhatikan: menggunakan id_cutomer sesuai screenshot kamu!)
        $customer = DB::table('customer')->where('id_customer', $pemesanan->id_customer)->first();
        $pembayaran->nama = $customer ? $customer->nama : '-';
        $pembayaran->no_telp = $customer ? $customer->no_telp : '-';
    } else {
        // Jika data pemesanan tidak ditemukan, isi dengan strip agar tidak error
        $pembayaran->tanggal_check_in = '-';
        $pembayaran->tanggal_check_out = '-';
        $pembayaran->kamar = '-';
        $pembayaran->nama = '-';
        $pembayaran->no_telp = '-';
    }

    return $pembayaran;
}

    public function showTransaksi($id) {
        $data = $this->ambilData($id);
        if (!$data) abort(404);
        
        $lamahari = (new \DateTime($data->tanggal_check_out))->diff(new \DateTime($data->tanggal_check_in))->days;
        return view('customer.bukti_transaksi', compact('data', 'lamahari'));
    }

    public function showPembayaran($id) {
    // 1. Ambil data yang sudah "dirakit" lengkap dengan relasi (kamar, customer, dll)
    $data = $this->ambilData($id);
    
    // 2. Jika data tetap null, tampilkan pesan
    if (!$data) {
        return "Data pembayaran tidak ditemukan.";
    }
    
    // 3. Hitung jumlah hari
    // Gunakan pengecekan agar tidak error kalau tanggalnya strip '-'
    $jumlah_hari = ($data->tanggal_check_in !== '-') 
        ? (new \DateTime($data->tanggal_check_out))->diff(new \DateTime($data->tanggal_check_in))->days 
        : 0;
    
    // 4. Kirim ke view
    return view('admin.bukti_pembayaran', compact('data', 'jumlah_hari'));
}
}