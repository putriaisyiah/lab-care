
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
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">LAB CARE</div>
        <h2>Selamat Datang</h2>
        <p>Login untuk mengakses sistem pemeliharaan laboratorium.</p>

        <form>
            <label>Email</label>
            <input type="email" placeholder="Masukkan email">

            <label>Password</label>
            <input type="password" placeholder="Masukkan password">

            <button type="button">LOGIN</button>
        </form>

        <a href="/" class="back">← Kembali ke Beranda</a>
    </div>
</body>
</html>
