<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kamar</title>
    <link rel="stylesheet" href="{{ asset('css/edit_kamar.css') }}">
</head>
<body>

    <form action="/kamar/update/{{ $kamar->id_kamar }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <h2 class="form-title">Edit Kamar</h2>

        <label>Nama Kamar:</label>
        <input type="text" name="nama_kamar" value="{{ $kamar->nama_kamar }}" required>

        <label>Jenis Kamar:</label>
        <input type="text" name="jenis" value="{{ $kamar->jenis }}" required>

        <label>Lokasi:</label>
        <input type="text" name="lokasi" value="{{ $kamar->lokasi }}" required>

        <label>Harga:</label>
        <input type="number" name="harga" value="{{ $kamar->harga }}" required>

        <label>Foto Saat Ini:</label>
        @if($kamar->foto)
            <img src="{{ asset('uploads/'.$kamar->foto) }}" class="image-preview" alt="Foto Kamar">
        @else
            <p style="color: #7f8c8d; font-size: 14px;">Tidak ada foto</p>
        @endif

        <label>Ganti Foto:</label>
        <input type="file" name="foto" accept="image/*">

        <button type="submit">Update Data</button>

        <a href="/kamar" class="back-link">← Kembali ke Daftar Kamar</a>
    </form>

</body>
</html>