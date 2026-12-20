
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PerpusKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #FFF9F5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 900px;
            min-height: 520px;
            display: flex;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        }

        .login-left {
            width: 50%;
            background: #DDEEDB;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .login-left h1 {
            color: #526E57;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .login-left p {
            color: #526E57;
            line-height: 1.7;
        }

        .book-icon {
            font-size: 90px;
            margin-bottom: 20px;
        }

        .login-right {
            width: 50%;
            padding: 60px 45px;
        }

        .login-right h2 {
            color: #526E57;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 9px;
            outline: none;
        }

        input:focus {
            border-color: #718B75;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #718B75;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #526E57;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 25px;
        }

        @media(max-width: 700px) {
            .login-container {
                width: 90%;
                flex-direction: column;
            }

            .login-left, .login-right {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-left">
        <div class="book-icon">📚</div>
        <h1>PerpusKu</h1>
        <p>
            Selamat datang di PerpusKu.
            Temukan berbagai koleksi buku dan
            nikmati kemudahan layanan perpustakaan digital.
        </p>
    </div>

    <div class="login-right">
        <h2>Selamat Datang!</h2>
        <p class="subtitle">Silakan login ke akun Anda.</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Masukkan email"
                   value="{{ old('email') }}" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password" required>

            <button type="submit">Login</button>
        </form>

        <div class="footer">
            © 2026 PerpusKu - Sistem Perpustakaan Digital
        </div>
    </div>

</div>

</body>
</html>
