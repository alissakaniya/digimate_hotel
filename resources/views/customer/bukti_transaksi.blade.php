<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Transaksi</title>
    <link rel="stylesheet" href="{{ asset('css/bukti_pembayaran.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Georgia&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <img src="{{ asset('uploads/gelombang.png') }}" class="wave">

    <div class="top-bar">
        <a href="{{ url('/') }}" class="home-btn">Back To Home 🏠</a>
    </div>

    <div class="header">
        <img src="{{ asset('uploads/logo.png') }}" alt="Logo Hotel" class="logo-hotel">
        <h1>DIGIMATE</h1>
        <h1>HOTEL</h1>
        <h2>Bukti Transaksi</h2>
    </div>

    <hr class="hr-line">

    <div class="section-title">
    Detail Transaksi
</div>

<div class="detail-section">

    <div class="detail-left">
        <p>👤 {{ $transaksi->card_name }}</p>
        <p>📞 {{ $transaksi->no_telp }}</p>
        <p>🛏 Kamar : {{ $transaksi->nama_kamar }}</p>
        <p>📅 {{ $transaksi->tanggal_check_in }} s/d {{ $transaksi->tanggal_check_out }}</p>
    </div>

    <div class="order-box">
        TRANSAKSI ID : {{ $transaksi->id_pembayaran }}
    </div>

</div>

<table>
    <tr>
        <th>No</th>
        <th>Metode Pembayaran</th>
        <th>Card Name</th>
        <th>Card Number</th>
        <th>Total</th>
    </tr>
    <tr>
    <td>1</td>
    <td>{{ $transaksi->metode }}</td>
    <td>{{ $transaksi->card_name }}</td>
    <td>{{ $transaksi->card_number }}</td> 
    <td>Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
</tr>
</table>

    <div class="download">
        <button onclick="window.print()">Unduh Resi</button>
    </div>
</div>

</body>
</html>