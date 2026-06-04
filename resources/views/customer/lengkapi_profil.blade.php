<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/lengkapi_profil.css') }}">
</head>
<body>

<form action="{{ route('profil.store') }}" method="POST">
    @csrf 
    <div class="container">

        <div class="hotel-brand">
            <img src="{{ asset('uploads/logo.png') }}" alt="hotel-logo">
            <span>Digmate Hotel</span>
        </div>

        <a href="{{ url('/') }}" class="back-btn">
            Back To Home <i class="fa-solid fa-house"></i>
        </a>

        <div class="left">
            <img src="{{ asset('uploads/hotel.png') }}" alt="Hotel">
        </div>

        <div class="right">
            <h2>Lengkapi Profil</h2>

            <div class="input-box">
                <label>Nama Lengkap</label>
                <div class="input-field">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="nama_customer" placeholder="Enter your Full Name" required>
                </div>
            </div>

            <div class="input-box">
                <label>Nomor Telepon</label>
                <div class="input-field">
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" name="no_telepon" placeholder="Enter your Phone Number" required>
                </div>
            </div>
            
            <div class="input-box">
                <label>Email</label>
                <div class="input-field">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Enter your Email" required>
                </div>
            </div>
            
            <div class="input-box">
                <label>Alamat</label>
                <div class="input-field">
                    <i class="fa-solid fa-location-dot"></i>
                    <input type="text" name="alamat" placeholder="Enter your Adress" required>
                </div>
            </div>

            <button type="submit" class="login-btn">Submit</button>

            <p class="bottom-text">
                Don't have an account? <a href="#">Register</a>
            </p>
        </div> </div> </form>

</body>
</html>