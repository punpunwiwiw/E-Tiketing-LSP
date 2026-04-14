<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin</title>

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

        /* ===== NAVBAR ===== */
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

        .btn-add {
            background: #8aaae5;
            color: white;
            padding: 8px 14px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(138, 170, 229, 0.3);
        }

        .logout {
            background: #8aaae5;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
            text-decoration: none;
            margin-left: 10px;
        }

        /* ===== CONTAINER ===== */
        .container {
            width: 90%;
            margin: 30px auto;
        }

        .card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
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
            font-size: 14px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:hover {
            background: rgba(138, 170, 229, 0.1);
        }

        .btn {
            padding: 6px 10px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .edit {
            background: #c7d2fe;
        }

        .delete {
            background: #fecaca;
            color: #7f1d1d;
        }

        .empty {
            text-align: center;
            color: #888;
            margin-top: 20px;
        }

        /* ===== MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 15px;
            width: 400px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .modal-actions {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
        }

        .close {
            background: #eee;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .submit {
            background: #8aaae5;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">✈️ Admin Panel</div>

        <div>
            <button class="btn-add" onclick="openModal()">+ Jadwal</button>
        </div>

        <div>
            <span>{{ Auth::user()->name }}</span>
            <a href="/logout" class="logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <!-- JADWAL -->
        <div class="card">
            <h3>📅 Data Jadwal Pesawat</h3>

            <table>
                <thead>
                    <tr>
                        <th>Pesawat</th>
                        <th>Rute</th>
                        <th>Keberangkatan</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($schedules as $s)
                        <tr>
                            <td>{{ $s->plane_name }}</td>
                            <td>{{ $s->origin }} → {{ $s->destination }}</td>
                            <td>{{ $s->departure }}</td>
                            <td>Rp {{ number_format($s->price) }}</td>
                            <td>{{ $s->stock }}</td>
                            <td>
                                <a class="btn edit" href="/admin/schedules/edit/{{ $s->id }}">Edit</a>
                                <a class="btn delete" onclick="return confirm('Hapus?')"
                                    href="/admin/schedules/delete/{{ $s->id }}">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- BOOKING -->
        <div class="card">
            <h3>📄 Konfirmasi Booking</h3>

            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Pesawat</th>
                        <th>Kursi</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($bookings as $b)
                        <tr>
                            <td>{{ $b->user->name }}</td>
                            <td>{{ $b->schedule->plane_name }}</td>
                            <td>{{ $b->total_seats }}</td>
                            <td>Rp {{ number_format($b->total_price) }}</td>
                            <td>{{ $b->payment_name }}</td>
                            <td>
    @if($b->payment)
        <img src="{{ asset('storage/' . $b->payment->payment_proof) }}"
             width="60"
             onclick="window.open(this.src)">
    @else
        <span style="color:#999;">Belum upload</span>
    @endif
</td>

                            <td>{{ $b->status }}</td>
                            <td>{{ $b->created_at->format('d/m/Y H:i') }}</td>

                            <!-- ✅ KONFIRMASI TIDAK HILANG -->
                            <td>
                                <form action="{{ route('admin.booking.updateStatus', $b->id) }}" method="POST"
                                    style="display:flex; gap:6px;">
                                    @csrf

                                    <select name="status" style="padding:6px; border-radius:8px;">
                                        <option value="pending" {{ $b->status == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="success" {{ $b->status == 'success' ? 'selected' : '' }}>Success
                                        </option>
                                        <option value="failed" {{ $b->status == 'failed' ? 'selected' : '' }}>Failed
                                        </option>
                                        <option value="canceled" {{ $b->status == 'canceled' ? 'selected' : '' }}>
                                            Canceled</option>
                                    </select>

                                    <button type="submit" class="btn-add" style="padding:6px 10px;">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <!-- MODAL TAMBAH JADWAL -->
    <div class="modal" id="modal">
        <div class="modal-content">
            <h3>Tambah Jadwal</h3>

            <form action="/admin/schedules/store" method="POST">
                @csrf

                <input type="text" name="plane_name" placeholder="Nama Pesawat">
                <input type="text" name="origin" placeholder="Asal">
                <input type="text" name="destination" placeholder="Tujuan">
                <input type="datetime-local" name="departure">
                <input type="number" name="price" placeholder="Harga">
                <input type="number" name="stock" placeholder="Stok">

                <div class="modal-actions">
                    <div class="close" onclick="closeModal()">Batal</div>
                    <button class="submit" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }

        window.onclick = function(e) {
            if (e.target == document.getElementById('modal')) {
                closeModal();
            }
        }
    </script>

</body>

</html>
