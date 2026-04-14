<!DOCTYPE html>
<html>

<head>
    <title>Riwayat Transaksi</title>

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
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .logo {
            font-weight: 600;
            color: #2f3e46;
        }

        .menu a {
            text-decoration: none;
            color: #555;
            padding: 6px 14px;
            border-radius: 10px;
            background: #8aaae5;
            color: white;
        }

        .logout {
            background: #8aaae5;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
            text-decoration: none;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h2 {
            color: #2f3e46;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            background: #8aaae5;
            color: white;
        }

        .card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(138, 170, 229, 0.2);
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: rgba(138, 170, 229, 0.1);
        }

        .status {
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
        }

        .menunggu {
            background: rgba(255, 165, 0, 0.15);
            color: orange;
        }

        .disetujui {
            background: rgba(0, 200, 100, 0.15);
            color: green;
        }

        .ditolak {
            background: rgba(255, 0, 0, 0.15);
            color: red;
        }

        .empty {
            text-align: center;
            color: #888;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="logo">✈️ E-Ticketing</div>

        <div class="menu">
            <a href="{{ route('dashboard') }}">Jadwal</a>
            <a href="{{ route('riwayat') }}" class="active">Riwayat</a>
        </div>

        <div>
            <span>{{ Auth::user()->name }}</span>
            <a href="/logout" class="logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="top-bar">
            <h2>📄 Riwayat Transaksi</h2>


        </div>

        <div class="card">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pesanan</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksi as $t)
                        <tr>
                            <td>{{ $t->id }}</td>

                            <td>{{ $t->booking->schedule->plane_name ?? '-' }}</td>

                            <td>Rp {{ number_format($t->total_bayar) }}</td>

                            <td>{{ $t->metode_pembayaran }}</td>

                            <td>
                                @if ($t->status == 'menunggu')
                                    <span class="status menunggu">Menunggu</span>
                                @elseif($t->status == 'disetujui')
                                    <span class="status disetujui">Disetujui</span>
                                @elseif($t->status == 'ditolak')
                                    <span class="status ditolak">Ditolak</span>
                                @endif
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($t->created_at)->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

</body>

</html>
