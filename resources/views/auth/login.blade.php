<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir Kantin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5ef;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(50, 70, 50, 0.10);
        }

        .login-banner {
            background: #71866c;
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-icon {
            font-size: 55px;
            margin-bottom: 25px;
        }

        .login-banner h1 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .login-banner p {
            color: #e4ebe0;
            line-height: 1.8;
            font-size: 14px;
        }

        .login-form {
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            color: #344333;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #899187;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #455442;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #e0e6dd;
            border-radius: 10px;
            font-family: inherit;
            outline: none;
            font-size: 13px;
        }

        input:focus {
            border-color: #71866c;
            box-shadow: 0 0 0 3px rgba(113, 134, 108, 0.10);
        }

        button {
            width: 100%;
            padding: 15px;
            background: #71866c;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #586e53;
        }

        .error {
            color: #d14c4c;
            font-size: 12px;
            margin-top: 7px;
        }

        .footer {
            text-align: center;
            color: #a0a99d;
            font-size: 11px;
            margin-top: 35px;
        }

        @media (max-width: 700px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-banner {
                padding: 30px;
                text-align: center;
            }

            .login-banner h1 {
                font-size: 25px;
            }

            .brand-icon {
                font-size: 40px;
                margin-bottom: 10px;
            }

            .login-form {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-banner">
        <div class="brand-icon">🌿</div>
        <h1>Kasir Kantin</h1>
        <p>
            Selamat datang di sistem kasir kantin.
            Kelola transaksi, barang, dan stok dengan
            lebih mudah dalam satu aplikasi.
        </p>
    </div>

    <div class="login-form">
        <h2>Selamat Datang!</h2>
        <p class="subtitle">Silakan login untuk melanjutkan.</p>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Login Sekarang</button>
        </form>

        <div class="footer">
            © {{ date('Y') }} Kasir Kantin
        </div>
    </div>

</div>

</body>
</html>
