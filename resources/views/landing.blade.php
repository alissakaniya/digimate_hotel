<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGMATE HOTEL</title>
    <link rel="stylesheet" href="{{ asset('css/landingpage.css') }}">
</head>
<body>

<!-- NAVBAR -->
<header>
    <nav class="navbar">
        <div class="logo">DIGMATE HOTEL</div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#rooms">Room</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="{{ url('login') }}" class="btn-login">Login</a></li>
        </ul>
    </nav>
</header>

<!-- HERO -->
<section id="hero">
    <img src="{{ asset('uploads/BGHOTEL.jpg') }}" id="hero-bg" alt="Pemandangan Hotel">

    <div class="hero-overlay"></div>

    <div class="container hero-inner">
        <div class="hero-left">
            <h1>Pengen ngopi sambil ditemenin pemandangan menawan?</h1>
            <h2>Staycation jadi makin berkesan!</h2>
            <h1>Yuk buktikan!</h1>
            <a href="{{ route('reservasi.index') }}" class="btn-primary">Booking</a>
        </div>
        <div class="hero-right">
            <img src="{{ asset('uploads/hero_image.png') }}" alt="Hotel Room">
        </div>
    </div>
</section>

<!-- ROOMS -->
<section id="rooms" class="rooms">
  <div class="container">
    <h2>Choose Your Room</h2>
    <div class="room-list-wrapper">
      <div class="room-list">
        @foreach($kamars as $row)
          <div class="room-card">
              <img src="{{ asset('uploads/'.$row->foto) }}" alt="{{ $row->jenis }}">
              <h3>{{ $row->jenis }}</h3>
              <p class="price">Rp {{ number_format($row->harga, 0, ',', '.') }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </div>

    <div class="linkdata">
  <a href="{{ route('katalog.kamar') }}" class="btn btn-primary">Lihat Selengkapnya</a>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section id="services">
  <div class="container">
    <p class="subtitle">what do we serve?</p>
    <h2>Services & Sell of Services</h2>

    <div class="service-list">
    <div class="service-card"><img src="{{ asset('uploads/h.housekeeping.png') }}" alt=""><p>Housekeeping</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.security.png') }}" alt=""><p>Security Service</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.enggineering.png') }}" alt=""><p>Engineering & Maintenance</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.cleaning services.png') }}" alt=""><p>Cleaning Services</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.bar.png') }}" alt=""><p>Bar Services</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.pet.png') }}" alt=""><p>Pet Care Service</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.spa.png') }}" alt=""><p>Spa & Wellness Treatment</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.wedding.png') }}" alt=""><p>Wedding Package</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.laundry.png') }}" alt=""><p>Laundry & Dry Cleaning</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.room services.png') }}" alt=""><p>Room Services</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.honeymoon.png') }}" alt=""><p>Honeymoon Package</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.reservatio.png') }}" alt=""><p>Reservation Service</p></div>
    <div class="service-card"><img src="{{ asset('uploads/h.welcome.png') }}" alt=""><p>Personalized Welcome</p></div>
</div>
  </div>
</section>

<!-- ABOUT -->
<section class="about">
    <div class="about-text">
        <h2>About Us</h2>
        <p>Selamat datang di DIGMATE HOTEL, tempat di mana kenyamanan, kehangatan, dan pelayanan terbaik menjadi prioritas utama kami. Berdiri dengan konsep modern dan elegan, DIGMATE HOTEL hadir untuk memberikan pengalaman menginap yang berkesan bagi setiap tamu, baik untuk perjalanan bisnis maupun liburan keluarga.</p>
        <p>Dengan kamar elegan, fasilitas lengkap, serta lokasi strategis dekat pusat kota dan destinasi menarik, DIGMATE HOTEL adalah pilihan sempurna untuk liburan bersama keluarga maupun perjalanan bisnis.</p>
    </div>
    <div class="about-img">
        <div class="circle-bg blue"></div>
        <div class="circle-bg yellow"></div>
        <img src="{{ asset('uploads/about_image.png') }}" alt="Hotel">
    </div>
</section>

<section id="about2">
  <div class="about2-container">
      <div class="about2-image-wrapper">
        <div class="layer layer-yellow"></div>
        <div class="layer layer-blue"></div>
        <img src="{{ asset('uploads/about_image.png') }}" alt="Hotel">
      </div>
      <div class="about2-text">
        <h2>About Us</h2>
        <p>DIGMATE HOTEL menghadirkan pengalaman menginap yang memadukan kenyamanan modern dengan pelayanan penuh perhatian. Setiap ruang dirancang dengan detail untuk menciptakan suasana hangat dan elegan, sehingga setiap tamu merasa istimewa sejak pertama tiba. Kami percaya bahwa perjalanan bukan hanya tentang tujuan, tetapi juga tentang pengalaman yang meninggalkan kesan mendalam. Di sini Anda akan menemukan tempat beristirahat yang menenangkan sekaligus ruang yang mendukung aktivitas bisnis dan momen kebersamaan bersama keluarga. DIGMATE HOTEL adalah rumah kedua, tempat di mana setiap langkah disambut dengan keramahan dan setiap momen menjadi lebih berharga</p>
      </div>
  </div>
</section>

<!-- LOCATION -->
<section id="location">
  <div class="container">
    <h2>LOKASI</h2>
    <div class="location-box">
        <p><strong>Alamat:</strong> Jl. Merapi No.12, Yogyakarta 55281</p>
        <p><strong>Telepon:</strong> +62 274 123456 | WhatsApp: +62 812-3456-7890</p>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.1736820296155!2d110.40745307461192!3d-7.771399777089896!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a59936d13337f%3A0x192aa5e5fbdc5308!2sMerapi%20Merbabu%20Hotels!5e0!3m2!1sid!2sid!4v1780209013361!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>

<!-- REVIEW -->
<section id="review">
  <div class="container">
    <h2>Review Customers</h2>
    <div class="review-list">
      <div class="review-card1">
        <h3>Maria – Surabaya</h3>
        <h4>★★★★★</h4>
        <p>"Hotel yang nyaman dengan suasana tenang. Anak-anak sangat suka kolam renangnya. Cocok untuk liburan keluarga."</p>
      </div>
      <div class="review-card2">
        <h3>Andi – Jakarta</h3>
        <h4>★★★★★</h4>
        <p>"Pelayanan ramah, kamar bersih, dan sarapan sangat variatif. Lokasi juga dekat pusat kota, sangat membantu untuk perjalanan bisnis."</p>
      </div>
      <div class="review-card1">
        <h3>John – Australia</h3>
        <h4>★★★★★</h4>
        <p>"Harga terjangkau dengan fasilitas mewah. Pasti akan kembali lagi!"</p>
      </div>
    </div>
  </div>
</section>

<!-- STAF -->    
<section class="testimonials">
    <h2>Our Staff</h2>
    <div class="testimonial-container">
        
        <div class="staff-wrapper">
            <input type="radio" name="staff" id="staf1" checked hidden>
            <label for="staf1"><img src="{{ asset('uploads/staff1.jpg') }}"></label>
            <div class="profile profile1">
                <h3>CEO</h3>
                <p>Berpengalaman lebih dari 15 tahun di industri perhotelan dengan fokus pada pengembangan layanan berbasis kenyamanan dan kualitas internasional. Memimpin DIGMATE HOTEL dengan visi menjadikannya destinasi utama bagi perjalanan bisnis maupun liburan keluarga.</p>
                <span class="author">Nase Adesone</span>
                <div class="rating">★★★★★</div>
            </div>
        </div>

        <div class="staff-wrapper">
            <input type="radio" name="staff" id="staf2" hidden>
            <label for="staf2"><img src="{{ asset('uploads/staff2.jpg') }}"></label>
            <div class="profile profile2">
                <h3>General Manager</h3>
                <p>Ahli dalam manajemen operasional dan kepuasan pelanggan dengan dedikasi tinggi. Berfokus pada efisiensi layanan dan membangun tim yang solid untuk memastikan setiap tamu mendapatkan pengalaman menginap yang tak terlupakan.</p>
                <span class="author">Nama Manager</span>
                <div class="rating">★★★★★</div>
            </div>
        </div>

        <div class="staff-wrapper">
            <input type="radio" name="staff" id="staf3" hidden>
            <label for="staf3"><img src="{{ asset('uploads/staff3.jpg') }}"></label>
            <div class="profile profile3">
                <h3>Head Chef</h3>
                <p>Kreator di balik hidangan istimewa kami, memadukan teknik kuliner modern dengan cita rasa lokal. Berkomitmen menghadirkan kualitas bahan premium dan inovasi menu yang menggugah selera setiap harinya.</p>
                <span class="author">Nama Chef</span>
                <div class="rating">★★★★★</div>
            </div>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-left">
    <h1>DIGIMATE HOTEL</h1>
    <p>Digimate Hotel adalah hotel berbintang yang menghadirkan kenyamanan, layanan profesional, serta suasana yang hangat bagi setiap tamu. Terletak di lokasi strategis, hotel ini mudah diakses dari pusat kota, destinasi wisata, maupun pusat bisnis.</p>
    <p>Alamat: Jl. Merapi No.12, Yogyakarta 55281 <br /> Telepon: +62 274 123456 | WhatsApp: +62 812-3456-7890 <br /> Check-in: 14:00 · Check-out: 12:00 <br /> Syarat & Ketentuan · Kebijakan Pembatalan · Kebijakan Privasi · FAQ</p>
  </div>
  <div class="footer-right" style="text-align:right; padding-left:40px;">
    <p><strong>Nama:</strong> Digimate Hotel</p>
    <p><strong>Alamat:</strong> Jl. Merapi No.12, Yogyakarta 55281</p>
    <p><strong>Telepon:</strong> +62 274 123456 | <strong>WhatsApp:</strong> +62 812-3456-7890</p>
    <p><strong>Email:</strong> info@merapiview.com</p>
    <p>Resepsionis 24 jam · Layanan Kamar 06:00–23:00</p>
    <p>Certified Clean by SafeStay · Logo OTA (Booking, Agoda)</p>
    <p>© 2025 Hotel Merapi View. All Rights Reserved. · NPWP: 01.234.567.8-901.000</p>
  </div>
</footer>
</body>
</html>