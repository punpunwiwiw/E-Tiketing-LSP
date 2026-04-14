<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register E-Ticketing</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            background: url('https://i.pinimg.com/736x/a1/27/71/a127716894491e18cf94e9d450e4fe6e.jpg') no-repeat center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* overlay terang */
        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, rgba(255, 255, 255, 0.25), rgba(255, 255, 255, 0.1));
        }

        /* TEXT KANAN */
        .hero {
            position: absolute;
            right: 80px;
            top: 50%;
            transform: translateY(-50%);
            color: #2f3e46;
            text-align: right;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: 300;
        }

        .hero p {
            margin-top: 10px;
            font-size: 14px;
            opacity: 0.7;
        }

        /* REGISTER BOX */
        .register-box {
            position: relative;
            width: 360px;
            padding: 30px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            color: #2f3e46;
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 500;
        }

        label {
            font-size: 12px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background: rgba(255, 255, 255, 0.9);
        }

        input:focus {
            outline: none;
            border-color: #8aaae5;
            box-shadow: 0 0 0 3px rgba(138, 170, 229, 0.2);
        }

        button {
            width: 100%;
            padding: 10px;
            border-radius: 25px;
            border: none;
            background: #8aaae5;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #6f96db;
        }

        /* LOGIN TEXT */
        .login-text {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: #666;
        }

        .login-text a {
            color: #8aaae5;
            text-decoration: none;
            font-weight: 500;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .hero {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- TEXT -->
    <div class="hero">
        <h1>Create your<br>journey.</h1>
        <p>start your travel experience today.</p>
    </div>

    <!-- REGISTER -->
    <div class="register-box">
        <h2>Sign Up</h2>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <label>Nama</label>
            <input type="text" name="name" placeholder="Masukkan nama" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">SIGN UP</button>
        </form>

        <p class="login-text">
            Sudah punya akun? <a href="/">Login</a>
        </p>
    </div>

</body>

</html>
