<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('/css/login.css') }}">
</head>
<body>

<form action="{{ route('login.post') }}" method="POST">
    @csrf <div class="container">
        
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
            <h2>Login</h2>

            <div class="input-box">
                <label>Username / Email</label>
                <div class="input-field">
                    <i class="fa-solid fa-user"></i>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="input-box">
                <label>Password</label>
                <div class="input-field">
                    <i class="fa-solid fa-key"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" class="login-btn">Login</button>
            
            <p class="bottom-text">
                Don't have an account? <a href="{{ url('/register') }}">Register</a>
            </p>
        </div>
    </div>
</form>
</body>
</html>