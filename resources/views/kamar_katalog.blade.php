<!DOCTYPE html>
<html>
<head>
    <title>Katalog Kamar</title>
    <style>
        .grid-kamar { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 20px; }
        .card { border: 1px solid #ccc; padding: 15px; border-radius: 8px; text-align: center; }
        .card img { width: 100%; height: 200px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Daftar Kamar Kami</h1>
    <div class="grid-kamar">
        @foreach($kamars as $kamar)
            <div class="card">
                <img src="{{ asset('uploads/'.$kamar->foto) }}" alt="Foto Kamar">
                <h3>{{ $kamar->jenis }}</h3>
                <p>Harga: Rp {{ number_format($kamar->harga, 0, ',', '.') }}</p>
                <a href="{{ route('reservasi.index') }}">Pesan Sekarang</a>
            </div>
        @endforeach
    </div>
</body>
</html>