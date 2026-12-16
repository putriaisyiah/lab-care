
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LAB CARE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background:
                radial-gradient(circle at 15% 20%, #501313, transparent 35%),
                radial-gradient(circle at 85% 80%, #551010, transparent 35%),
                #090b0e;
        }

        .login-card {
            width: 90%;
            max-width: 420px;
            padding: 40px;
            background: #15191e;
            border: 1px solid #343940;
            border-radius: 18px;
            box-shadow: 0 0 35px #d7192020;
        }

        .logo {
            color: #ef353b;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        h2 {
            margin-bottom: 10px;
        }

        p {
            color: #a5a9af;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border-radius: 8px;
            border: 1px solid #41464d;
            background: #0d1014;
            color: white;
        }

        input:focus {
            outline: none;
            border-color: #ef353b;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            border: none;
            border-radius: 8px;
            background: #e52b32;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #bd171e;
        }

        .back {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #aaa;
            text-decoration: none;
        }

        .error-message {
            background: #401c20;
            border: 1px solid #70252d;
            color: #ff777d;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success-message {
            background: #173b2b;
            border: 1px solid #286344;
            color: #86efac;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .input-error {
            color: #ff777d;
            font-size: 13px;
            margin-top: 6px;
        }
    </style>
</head>

<body>
    <div class="login-card">

        <div class="logo">LAB CARE</div>

        <h2>Selamat Datang</h2>

        <p>Login untuk mengakses sistem pemeliharaan laboratorium.</p>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan kesalahan --}}
        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form login --}}
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >

            <button type="submit">LOGIN</button>
        </form>

        <a href="{{ route('landing') }}" class="back">
            ← Kembali ke Beranda
        </a>

    </div>
</body>
</html>
