<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reserve Page</title>
    <link rel="stylesheet" href="{{ asset('css/reservasi.css') }}">
</head>
<body>
<div class="container">
    <div class="reserve-page">
        {{-- Tombol Back sesuai versi Native --}}
        <a href="{{ url('/') }}" class="back-home">Back To Home</a>
        
        {{-- Search Input tambahan --}}
        <input type="search" placeholder="Search..." />
        
        <h1>RESERVE</h1>
        
        <form method="POST" action="{{ route('reservasi.store') }}">
            @csrf
            
            <label for="nama">Nama</label>
            <input id="nama" name="nama" type="text" placeholder="Your Name" required />
            
            <label for="kamar">Pilihan Kamar</label>
            <select name="id_kamar" required>
                <option value="">-- Pilih Jenis Kamar --</option>
                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id_kamar }}">{{ $kamar->jenis }}</option>
                @endforeach
            </select>
            
            <label for="telephone">No Telephone</label>
            <input id="telephone" name="telephone" type="tel" placeholder="08123456789" required />
            
            <label for="tanggal_check_in">Tanggal Check In</label>
            <input name="tanggal_check_in" type="date" required min="{{ date('Y-m-d') }}" />
            
            <label for="tanggal_check_out">Tanggal Check Out</label>
            <input name="tanggal_check_out" type="date" required min="{{ date('Y-m-d') }}" />

            <button type="submit">BOOKING</button>
        </form>

        {{-- Bagian Hotel Kami --}}
        <h3>Hotel Kami</h3>
        <div style="display:flex; gap:15px;">
            <img src="{{ asset('uploads/lobby1.jpg') }}" alt="Room 1" style="width:120px; border-radius:10px;" />
            <img src="{{ asset('uploads/lobby2.jpg') }}" alt="Room 2" style="width:120px; border-radius:10px;" />
        </div>
    </div>

    <div class="price-list">
        <h2>Price</h2>
        @foreach($priceList as $item)
            <div class="price-item">
                <img src="{{ asset('uploads/'.$item->foto) }}" alt="{{ $item->jenis }}" style="width:120px; height:80px; object-fit:cover; border-radius:10px;" />
                <div>
                    <div>⭐⭐⭐⭐</div>
                    <div>{{ $item->jenis }}</div>
                    <div>Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                </div>
            </div>
        @endforeach
        <p class="note">
            Sudah siap menginap dengan nyaman? Yuk, tentukan kamar favoritmu sekarang 🏠✨¸ dan nikmati fasilitas lengkap + serunya bisa sediakan khusus untukmu!🫂✨
        </p>
    </div>
</div>
</body>
</html>