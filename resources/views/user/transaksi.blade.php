<!DOCTYPE html>
<html>

<head>
    <title>Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .extra-field {
            display: none;
        }
    </style>
</head>

<body>

    <div class="container mt-4">

        <h2>Transaksi Pembayaran</h2>

        <div class="card p-3 mt-3">

            <p><b>Total:</b> Rp {{ number_format($booking->total_price) }}</p>

            <form action="{{ route('transaksi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                <select name="metode" id="metode" class="form-control mb-3" onchange="showFields()" required>
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="BCA">BCA</option>
                    <option value="BRI">BRI</option>
                    <option value="BNI">BNI</option>
                    <option value="DANA">DANA</option>
                </select>

                <div id="bankField" class="extra-field">
                    <input type="text" name="no_rekening" class="form-control mb-2" placeholder="Nomor Rekening">
                    <input type="text" name="nama_rekening" class="form-control mb-3" placeholder="Atas Nama">
                </div>

                <!-- 🔥 E-WALLET -->
                <div id="ewalletField" class="extra-field">
                    <input type="text" name="no_hp" class="form-control mb-2" placeholder="Nomor HP">
                    <input type="text" name="nama_akun" class="form-control mb-3" placeholder="Nama Akun">
                </div>

                <!-- BUKTI -->
                <input type="file" name="bukti" class="form-control mb-3" required>

                <button class="btn btn-primary w-100">Kirim</button>
            </form>

        </div>

    </div>

    <script>
        function showFields() {
            const metode = document.getElementById('metode').value;

            const bankField = document.getElementById('bankField');
            const ewalletField = document.getElementById('ewalletField');

            // reset semua
            bankField.style.display = 'none';
            ewalletField.style.display = 'none';

            if (metode === 'BCA' || metode === 'BRI' || metode === 'BNI') {
                bankField.style.display = 'block';
            }

            if (metode === 'DANA') {
                ewalletField.style.display = 'block';
            }
        }
    </script>

</body>

</html>
