<!DOCTYPE html>
<html>

<head>
    <title>Edit Jadwal</title>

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

        .menu a:hover,
        .menu a.active {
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
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }

        .card {
            width: 650px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 30px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .title {
            font-size: 20px;
            font-weight: 600;
            color: #2f3e46;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .title span {
            margin-right: 8px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            display: block;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: none;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.05);
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 0 2px #8aaae5;
        }

        .full {
            grid-column: span 2;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #8aaae5;
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo">✈️ Admin Panel</div>

        <div class="menu">
            <a href="/admin/schedules/create">+ Jadwal</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </div>

        <div>
            <span>{{ Auth::user()->name }}</span>
            <a href="/logout" class="logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="card">

            <div class="title">
                <span>✈️</span> Edit Jadwal Penerbangan
            </div>

            <form action="/admin/schedules/update/{{ $schedule->id }}" method="POST">
                @csrf

                <div class="grid">

                    <div class="full">
                        <label>Nama Pesawat</label>
                        <input type="text" name="plane_name" value="{{ $schedule->plane_name }}" required>
                    </div>

                    <div>
                        <label>Asal</label>
                        <input type="text" name="origin" value="{{ $schedule->origin }}" required>
                    </div>

                    <div>
                        <label>Tujuan</label>
                        <input type="text" name="destination" value="{{ $schedule->destination }}" required>
                    </div>

                    <div class="full">
                        <label>Waktu Keberangkatan</label>
                        <input type="datetime-local" name="departure"
                            value="{{ date('Y-m-d\TH:i', strtotime($schedule->departure)) }}" required>
                    </div>

                    <div>
                        <label>Harga</label>
                        <input type="number" name="price" value="{{ $schedule->price }}" required>
                    </div>

                    <div>
                        <label>Stok Kursi</label>
                        <input type="number" name="stock" value="{{ $schedule->stock }}" required>
                    </div>

                </div>

                <button type="submit">Update Jadwal</button>
            </form>

        </div>

    </div>

</body>

</html>
