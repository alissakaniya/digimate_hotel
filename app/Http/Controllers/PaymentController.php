<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; // Tambahkan ini!

class PaymentController extends Controller
{
    public function show($id_pemesanan) {
        $reservasi = DB::table('pemesanan as p')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->where('p.id_pemesanan', $id_pemesanan)
            ->first();

        if (!$reservasi) return back()->with('error', 'Reservasi tidak ditemukan!');

        $checkin = Carbon::parse($reservasi->tanggal_check_in);
        $checkout = Carbon::parse($reservasi->tanggal_check_out);
        $total_harga = $reservasi->harga * $checkout->diffInDays($checkin);

        return view('payment', compact('reservasi', 'total_harga'));
    }

    public function process(Request $request) {
        $id_bayar = DB::table('pembayaran')->insertGetId([
            'id_pemesanan' => $request->id_pemesanan,
            'id_customer'  => 1,
            'metode'       => 'Credit Card',
            'jumlah'       => $request->total_harga,
            'tanggal'      => date('Y-m-d'),
            'card_name'    => $request->card_name,
            'card_number'  => $request->card_number,
            'expiry_month' => $request->expiry_month,
            'cw'           => $request->cw,
        ]);

        return redirect()->route('bukti.pembayaran', $id_bayar)
                         ->with('success', 'Pembayaran berhasil!');
    }

    public function bukti($id) {
    $transaksi = DB::table('pembayaran as t')
        ->join('pemesanan as p', 't.id_pemesanan', '=', 'p.id_pemesanan')
        ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
        ->join('customer as c', 't.id_customer', '=', 'c.id_customer')
        ->select(
            't.*',
            'p.tanggal_check_in',
            'p.tanggal_check_out',
            'k.jenis as nama_kamar',
            'c.no_telp'
        )
        ->where('t.id_pembayaran', $id)
        ->first();
        if (!$transaksi) return back()->with('error', 'Bukti tidak ditemukan!');

    $checkin = Carbon::parse($transaksi->tanggal_check_in);
    $checkout = Carbon::parse($transaksi->tanggal_check_out);
    $jumlah_hari = $checkout->diffInDays($checkin);

    // --- PERBAIKAN LOGIKA ---
    // 1. Cek apakah user sudah login
    if (Auth::check()) {
        // 2. Jika login, baru cek rolenya
        if (Auth::user()->role == 'admin') {
            return view('admin.bukti_pembayaran', compact('transaksi', 'jumlah_hari'));
        } else {
            return view('customer.bukti_transaksi', compact('transaksi', 'jumlah_hari'));
        }
    } else {
        // 3. Jika belum login, arahkan ke halaman login
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
    }
}
}