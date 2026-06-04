<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kamar</title>
    <link rel="stylesheet" href="{{ asset('css/insert_data_kamar.css') }}">
</head>
<body>

    <form action="/kamar/simpan" method="POST" enctype="multipart/form-data">
        @csrf 
        
        <h2 class="form-title">Tambah Kamar</h2>

        <label>Nama Kamar:</label>
        <input type="text" name="nama_kamar" placeholder="Contoh: Deluxe Room A" required>

        <label>Jenis Kamar:</label>
        <input type="text" name="jenis" required>

        <label>Lokasi:</label>
        <input type="text" name="lokasi" required>

        <label>Harga:</label>
        <input type="number" name="harga" required>

        <label>Foto Kamar:</label>
        <input type="file" name="foto" accept="image/*" required>

        <button type="submit">Tambah Kamar</button>

        <a href="/kamar" class="back-link">← Kembali ke Daftar Kamar</a>
    </form>

</body>
</html>