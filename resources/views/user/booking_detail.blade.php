<!DOCTYPE html>
<html>
<head>
    <title>Detail Pemesanan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(rgba(255,255,255,0.88), rgba(255,255,255,0.88)),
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
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
            backdrop-filter: blur(6px);
        }

        h2 {
            text-align: center;
            margin-bottom: 18px;
            color: #333;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.5;
            color: #444;
        }

        .price {
            color: #4f7cff;
            font-weight: bold;
            font-size: 16px;
        }

        hr {
            margin: 18px 0;
            border: none;
            border-top: 1px solid #eee;
        }

        label {
            font-size: 14px;
            color: #333;
            margin-top: 10px;
            display: block;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 10px;
            border: 1px solid #ddd;
            outline: none;
            transition: 0.2s;
        }

        input[type="number"]:focus {
            border-color: #4f7cff;
            box-shadow: 0 0 0 3px rgba(79,124,255,0.15);
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid #eee;
            margin-top: 8px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .payment-option:hover {
            border-color: #4f7cff;
            background: #f6f9ff;
        }

        .payment-option input {
            transform: scale(1.1);
        }

        .total-box {
            margin-top: 12px;
            font-size: 15px;
        }

        .total-box span {
            color: #4f7cff;
            font-weight: bold;
        }

        button {
            width: 100%;
            margin-top: 20px;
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
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(79,124,255,0.25);
        }
    </style>
</head>

<body>

<div class="card">

    <h2>Order Tiket</h2>

    <div class="info">
        <p><b>{{ $schedule->plane_name }}</b></p>
        <p>{{ $schedule->origin }} → {{ $schedule->destination }}</p>
        <p class="price">Rp {{ number_format($schedule->price) }}</p>
    </div>

    <hr>

    <form action="/booking/{{ $schedule->id }}" method="POST">
        @csrf

        <label>Jumlah Kursi</label>
        <input type="number" name="total_seats" min="1" max="{{ $schedule->stock }}" required id="qty">

        <div class="total-box">
            Total: <span id="total">Rp 0</span>
        </div>

        <label>Metode Pembayaran</label>

        <label class="payment-option">
            <input type="radio" name="payment_method" value="BRI - 12345678" required>
            BRI - 12345678
        </label>

        <label class="payment-option">
            <input type="radio" name="payment_method" value="BCA - 87654321" required>
            BCA - 87654321
        </label>

        <label class="payment-option">
            <input type="radio" name="payment_method" value="BNI - 27349239" required>
            BNI - 27349239
        </label>

        <button type="submit">Lanjut Pembayaran</button>
    </form>

</div>

<script>
    const qty = document.getElementById('qty');
    const total = document.getElementById('total');
    const price = {{ $schedule->price }};

    qty.addEventListener('input', () => {
        let val = parseInt(qty.value) || 0;
        total.innerText = "Rp " + (val * price).toLocaleString();
    });
</script>

</body>
</html>
