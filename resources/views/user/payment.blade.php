<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(rgba(255,255,255,0.85), rgba(255,255,255,0.85)),
                        url('https://i.pinimg.com/736x/a1/27/71/a127716894491e18cf94e9d450e4fe6e.jpg');
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            width: 420px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(8px);
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #333;
        }

        .section-title {
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 10px;
            color: #444;
        }

        .info {
            font-size: 14px;
            color: #555;
            line-height: 1.6;
        }

        .price {
            color: #4f7cff;
            font-weight: bold;
        }

        hr {
            margin: 15px 0;
            border: none;
            border-top: 1px solid #eee;
        }

        .bank-box {
            background: #f6f9ff;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            color: #4f7cff;
        }

        input[type="file"] {
            width: 100%;
            margin-top: 8px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fafafa;
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 12px;
            background: linear-gradient(135deg, #4f7cff, #6a9bff);
            border: none;
            color: white;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79,124,255,0.25);
        }

        .label {
            font-size: 13px;
            margin-top: 10px;
            color: #666;
        }
    </style>
</head>

<body>

<div class="card">

    <h2>💳 Payment</h2>

    <hr>

    <div class="section-title">Detail Pesanan</div>

    <div class="info">
        <p><b>Pesawat:</b> {{ $booking->schedule->plane_name }}</p>
        <p><b>Rute:</b> {{ $booking->schedule->origin }} → {{ $booking->schedule->destination }}</p>
        <p><b>Jumlah Kursi:</b> {{ $booking->total_seats }}</p>
        <p><b>Total Tagihan:</b> <span class="price">Rp {{ number_format($booking->total_price) }}</span></p>
    </div>

    <hr>

    <div class="section-title">Transfer ke Rekening</div>

    <div class="bank-box">
        {{ $booking->payment_method }}
    </div>

    <hr>

    <form action="/payment/{{ $booking->id }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="label">Upload Bukti Pembayaran</div>

        <input type="file" name="payment_proof" required>

        <button type="submit">Upload & Konfirmasi</button>
    </form>

</div>

</body>
</html>
