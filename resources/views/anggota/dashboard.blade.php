
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota - PerpusKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #FFF9F5;
            color: #444;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: #DDEEDB;
            padding: 30px 20px;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #526E57;
            text-align: center;
            margin-bottom: 45px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #526E57;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .menu a.active,
        .menu a:hover {
            background: #F7DCE8;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h1 {
            color: #526E57;
            font-size: 27px;
        }

        .logout {
            background: #F7DCE8;
            color: #80566A;
            border: none;
            padding: 11px 20px;
            border-radius: 9px;
            cursor: pointer;
        }

        .welcome {
            background: #DDEEDB;
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #526E57;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #526E57;
            line-height: 1.7;
        }

        .info {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .info h2 {
            color: #526E57;
            margin-bottom: 15px;
        }

        .info p {
            color: #777;
            line-height: 1.7;
        }

        .book-box {
            background: #F7DCE8;
            padding: 25px;
            border-radius: 15px;
        }

        .book-box h2 {
            color: #80566A;
            margin-bottom: 12px;
        }

        .book-box p {
            color: #765D68;
            line-height: 1.7;
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="logo">📚 PerpusKu</div>

    <div class="menu">
        <a href="#" class="active">🏠 Dashboard</a>
        <a href="#profil">👤 Profil Anggota</a>
        <a href="#buku">📖 Informasi Buku</a>
        <a href="{{ route('anggota.katalog') }}"
   style="display:inline-block; padding:12px 18px;
   background:#DDEEDB; color:#333;
   text-decoration:none; border-radius:8px;">
    📚 Lihat Katalog Buku
</a>

<a href="{{ route('anggota.peminjaman') }}">
    📖 Peminjaman Saya
</a>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <h1>Dashboard Anggota</h1>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>

    <div class="welcome">
        <h2>Halo, {{ Auth::user()->name }}! 👋</h2>
        <p>
            Selamat datang di PerpusKu.
            Temukan berbagai koleksi buku dan nikmati
            kemudahan layanan perpustakaan digital.
        </p>
    </div>

    <div class="info" id="profil">
        <h2>Profil Anggota</h2>
        @php
            $member = Auth::user()->member;
        @endphp

        @if($member)
            <p>Nomor Anggota: {{ $member->nomor_anggota }}</p>
            <p>Nama: {{ $member->nama }}</p>
            <p>Email: {{ Auth::user()->email }}</p>
        @else
            <p>Data profil anggota belum tersedia.</p>
        @endif
    </div>

    <div class="book-box" id="buku">
        <h2>Informasi Perpustakaan 📚</h2>
        <p>
            Saat ini tersedia {{ \App\Models\Book::count() }} koleksi buku
            di PerpusKu. Silakan kunjungi perpustakaan
            untuk menikmati layanan peminjaman buku.
        </p>
    </div>

</div>

</body>
</html>
