<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kamar - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/data_kamar.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="logo">Admin Digimate Hotel</div>
        <div class="menu">
            <a href="/">Balik ke Home</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
    </nav>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="header-section">
            <h2>Data Kamar</h2>
            <a href="/insert-data-kamar" class="btn-tambah">+ Tambah Data Kamar</a>
        </div>
        
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kamar</th> <th>Foto</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kamars as $kamar)
                <tr>
                    <td>{{ $kamar->id_kamar }}</td>
                    <td>{{ $kamar->nama_kamar }}</td> <td>
                        @if($kamar->foto)
                            <img src="{{ asset('uploads/'.$kamar->foto) }}" width="80" alt="Foto Kamar">
                        @else
                            <span style="color: #999;">No Image</span>
                        @endif
                    </td>
                    <td>{{ $kamar->jenis }}</td>
                    <td>{{ $kamar->lokasi }}</td>
                    <td>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="/kamar/edit/{{ $kamar->id_kamar }}" class="btn-edit">Edit</a> |
                        <a href="/kamar/hapus/{{ $kamar->id_kamar }}" onclick="return confirm('Yakin ingin hapus data ini?')" class="btn-hapus">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>