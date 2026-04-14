<!DOCTYPE html>
<html>

<head>
    <title>Riwayat Pemesanan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background:
                linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.85)),
                url('https://i.pinimg.com/736x/a1/27/71/a127716894491e18cf94e9d450e4fe6e.jpg');
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        h2 {
            color: #2f3e46;
            margin-bottom: 10px;
        }

        .back {
            display: inline-block;
            margin: 10px 0 20px;
            color: #8aaae5;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }

        .card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 12px;
        }

        thead {
            background: #eaf1ff;
        }

        th {
            text-align: left;
            padding: 12px;
            font-size: 13px;
            color: #444;
        }

        td {
            padding: 12px;
            font-size: 13px;
            color: #555;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tr:hover {
            background: #f7faff;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 40px;
        }

        .status {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            display: inline-block;
            text-transform: capitalize;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .cancel {
            background: #fee2e2;
            color: #7f1d1d;
        }

        img {
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .payment {
            font-weight: 500;
            color: #2f3e46;
            text-transform: uppercase;
            font-size: 12px;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 8px;
            background: #f1f5ff;
            color: #5b6cff;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>📄 Riwayat Pemesanan</h2>
        <a href="/dashboard" class="back">← Kembali ke Dashboard</a>

        <div class="card">

            @if ($orders->isEmpty())
                <p class="empty">Belum ada riwayat pemesanan</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Pesawat</th>
                            <th>Rute</th>
                            <th>Kursi</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($orders as $item)
                            <tr>
                                <td>
                                    <span class="badge">{{ $item->schedule->plane_name }}</span>
                                </td>

                                <td>
                                    {{ $item->schedule->origin }} → {{ $item->schedule->destination }}
                                </td>

                                <td>{{ $item->total_seats }}</td>

                                <td>
                                    Rp {{ number_format($item->total_price) }}
                                </td>

                                <td class="payment">
                                    {{ $item->payment_name }}
                                </td>

                                <td>
                                    @if ($item->payment)
                                        <img src="{{ asset('storage/' . $item->payment->payment_proof) }}" width="70">
                                    @else
                                        <span style="color:#999;">Belum upload</span>
                                    @endif
                                </td>


                                <td>
                                    <span
                                        class="status 
                            @if ($item->status == 'success') success 
                            @elseif($item->status == 'pending') pending 
                            @else cancel @endif">
                                        {{ $item->status }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            @endif

        </div>

    </div>

</body>

</html>
