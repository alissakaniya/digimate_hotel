<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Payment Page</title>
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">
</head>
<body>

<div class="container">
    <h2 class="title">Payment Details</h2>
    <div class="payment-wrapper">
        <div class="payment-content">

            @if(session('success'))
                <div class="alert alert-success" style="background: #28a745; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="background: #dc3545; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('payment.process') }}" method="POST" class="payment-form">
                @csrf
                <input type="hidden" name="id_pemesanan" value="{{ $reservasi->id_pemesanan }}">
                <input type="hidden" name="total_harga" value="{{ $total_harga }}">

                <label>Cardholder Name</label>
                <input type="text" name="card_name" value="{{ $reservasi->nama_customer }}" required>

                <label>Card Number</label>
                <input type="text" name="card_number" placeholder="0000 0000 0000 0000" required>

                <div class="row">
                    <div class="input-small">
                        <label>Expiry Month</label>
                        <select name="expiry_month" required>
                            <option value="">Month</option>
                            @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $m)
                                <option value="{{ $m }}">{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-small">
                        <label>CW (3 angka di belakang kartu)</label>
                        <input type="text" name="cw" placeholder="123" required>
                    </div>
                </div>

                <label>Check-in</label>
                <input type="date" value="{{ $reservasi->tanggal_check_in }}" readonly>

                <label>Check-out</label>
                <input type="date" value="{{ $reservasi->tanggal_check_out }}" readonly>

                <label>Total (Rp)</label>
                <input type="text" value="{{ number_format($total_harga, 0, ',', '.') }}" readonly>

                <button type="submit" name="pay">Pay</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>