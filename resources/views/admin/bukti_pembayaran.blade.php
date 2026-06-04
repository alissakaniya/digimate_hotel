<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran</title>
    <link rel="stylesheet" href="{{ asset('css/bukti_pembayaran.css') }}">
</head>
<body>

<div class="container">
    <hr class="hr-line">

    <div class="detail-title">
        <h3>Detail Transaksi</h3>
    </div>

    <div class="detail-section">
        <div class="detail-left">
            <p>👤 {{ $transaksi->card_name }}</p>
            <p>📞{{ $transaksi->no_telp }}</p>
        </div>
        <div class="order-box">
            TRANSAKSI ID : {{ $transaksi->id_pembayaran }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Metode Pembayaran</th>
                <th>Card Name</th>
                <th>Card Number</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>{{ $transaksi->metode }}</td>
                <td>{{ $transaksi->card_name }}</td>
                <td>**** **** **** {{ substr($transaksi->card_number, -4) }}</td>
                <td>Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        <p>Total Pembayaran: Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</p>
    </div>

    <div class="download">
        <button onclick="window.print()">Unduh Resi</button>
    </div>
</div>