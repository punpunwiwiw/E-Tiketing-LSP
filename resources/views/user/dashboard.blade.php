<!DOCTYPE html>
<html>

<head>
    <title>Dashboard User</title>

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

        .menu {
            display: flex;
            gap: 10px;
        }

        .menu a {
            text-decoration: none;
            color: #555;
            padding: 6px 14px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .menu a.active,
        .menu a:hover {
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

        .card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        h3 {
            margin-bottom: 15px;
            color: #2f3e46;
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

        .btn {
            background: #8aaae5;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
        }

        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            display: none;
            justify-content: center;
            align-items: center;
        }

        .popup-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 15px;
            width: 300px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .popup-box h3 {
            margin-bottom: 10px;
        }

        .popup-box p {
            margin-bottom: 20px;
            color: #555;
        }

        .popup-box a {
            display: inline-block;
            margin-bottom: 10px;
            background: #8aaae5;
            color: white;
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
        }

        .popup-box button {
            background: #ccc;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo">✈️ E-Ticketing</div>

        <div class="menu">
            <a href="#" class="active" onclick="showTab('schedule', this)">Jadwal</a>
            <a href="/history">Riwayat</a>
        </div>

        <div>
            <span>{{ Auth::user()->name }}</span>
            <a href="/logout" class="logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <div id="schedule" class="card">
            <h3>📅 Jadwal Penerbangan</h3>

            <table>
                <thead>
                    <tr>
                        <th>Pesawat</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Keberangkatan</th>
                        <th>Harga</th>
                        <th>Sisa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $item)
                        <tr>
                            <td>{{ $item->plane_name }}</td>
                            <td>{{ $item->origin }}</td>
                            <td>{{ $item->destination }}</td>
                            <td>{{ $item->departure }}</td>
                            <td>Rp {{ number_format($item->price) }}</td>
                            <td>{{ $item->stock }}</td>
                            <td>
                                <button class="btn" onclick="openPopup('{{ $item->id }}')">Pesan</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($schedules->isEmpty())
                <p style="text-align:center;color:#888;margin-top:20px;">
                    Belum ada jadwal penerbangan
                </p>
            @endif
        </div>

        <div id="history" class="card hidden">
            <h3>📄 Riwayat Transaksi</h3>

            @if (empty($transactions) || $transactions->isEmpty())
                <p style="text-align:center;color:#888;margin-top:20px;">
                    Belum ada transaksi
                </p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pesawat</th>
                            <th>Tujuan</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $t)
                            <tr>
                                <td>{{ $t->code }}</td>
                                <td>{{ $t->plane_name }}</td>
                                <td>{{ $t->destination }}</td>
                                <td>{{ $t->status }}</td>
                                <td>Rp {{ number_format($t->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>

    <div id="popup" class="popup">
        <div class="popup-box">
            <h3>Konfirmasi</h3>
            <p>Yakin mau pesan tiket ini?</p>

            <a id="confirmBtn" href="#">Ya, Pesan</a><br>
            <button onclick="closePopup()">Batal</button>
        </div>
    </div>

    <script>
        function openPopup(id) {
            document.getElementById('popup').style.display = 'flex';
            document.getElementById('confirmBtn').href = '/booking/' + id;
        }

        function closePopup() {
            document.getElementById('popup').style.display = 'none';
        }

        function showTab(tab, el) {
            document.getElementById('schedule').classList.add('hidden');
            document.getElementById('history').classList.add('hidden');

            document.getElementById(tab).classList.remove('hidden');

            document.querySelectorAll('.menu a').forEach(a => a.classList.remove('active'));
            el.classList.add('active');
        }
    </script>

</body>

</html>
