<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Digmate Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/regis.css') }}">
    <style>
        .error-box { color: #d9534f; background: #f9d6d5; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
    
<form action="{{ route('register.post') }}" method="POST">
    @csrf 
    
    <div class="container">
        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <a href="{{ url('/') }}" class="back-btn">
            Back To Home <i class="fa-solid fa-house"></i>
        </a>

        <div class="hotel-brand">
            <span>DIGMATE HOTEL</span>
            <img src="{{ asset('uploads/logo.png') }}" alt="hotel-logo">
        </div>

        <div class="left">
            <div class="input-box">
                <label>Nama Lengkap</label>
                <div class="input-field">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>
            </div>

            <div class="input-box">
                <label>Email</label>
                <div class="input-field">
                    <i class="fa-solid fa-envelope"></i> <input type="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="input-box">
                <label>Password</label>
                <div class="input-field">
                    <i class="fa-solid fa-key"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" class="btn">REGISTRASI</button>
        </div>

        <div class="right">
            <img src="{{ asset('uploads/hotel.png') }}" alt="Hotel">
        </div>
    </div>
</form>

</body>
</html>