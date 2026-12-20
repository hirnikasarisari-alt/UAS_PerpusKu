<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PerpusKu</title>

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
            margin-bottom: 45px;
            text-align: center;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #526E57;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 10px;
            transition: 0.2s;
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
            background: #F7DCE8;
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #80566A;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #765D68;
            line-height: 1.6;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .card .icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #718B75;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 25px;
            font-weight: bold;
            color: #526E57;
        }

        .section {
            margin-top: 35px;
            background: white;
            padding: 25px;
            border-radius: 15px;
        }

        .section h2 {
            color: #526E57;
            margin-bottom: 12px;
        }

        .section p {
            color: #777;
            line-height: 1.6;
        }

        .book-button {
            display: inline-block;
            margin-top: 18px;
            background: #718B75;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 9px;
        }

        .book-button:hover {
            background: #526E57;
        }

        @media(max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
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

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="logo">📚 PerpusKu</div>

    <div class="menu">
        <a href="{{ route('admin.dashboard') }}" class="active">
            🏠 Dashboard
        </a>

        <a href="{{ route('books.index') }}">
            📚 Kelola Data Buku
        </a>

        <a href="{{ route('categories.index') }}">
            📂 Kelola Kategori
        </a>

        <a href="#informasi">
            📖 Informasi Perpustakaan
        </a>
        <a href="{{ route('borrowings.index') }}">
    Data Peminjaman
</a>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <h1>Dashboard Admin</h1>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>

    <div class="welcome">
        <h2>Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
        <p>
            Selamat datang di halaman Admin PerpusKu.
            Kelola koleksi buku dan layanan perpustakaan digital
            melalui sistem ini.
        </p>
    </div>

    <div class="cards">
        <div class="card">
            <div class="icon">📚</div>
            <h3>Total Buku</h3>
            <p>{{ \App\Models\Book::count() }}</p>
        </div>

        <div class="card">
            <div class="icon">🏷️</div>
            <h3>Kategori Buku</h3>
            <p>{{ \App\Models\Category::count() }}</p>
        </div>

        <div class="card">
            <div class="icon">👥</div>
            <h3>Total Anggota</h3>
            <p>{{ \App\Models\Member::count() }}</p>
        </div>

        <div class="card">
            <div class="icon">📋</div>
            <h3>Peminjaman Aktif</h3>
            <p>{{ \App\Models\Borrowing::where('status', 'dipinjam')->count() }}</p>
        </div>
    </div>

    <div class="section">
        <h2>Kelola Data Buku</h2>
        <p>
            Tambahkan, lihat, edit, dan hapus koleksi buku
            yang tersedia di perpustakaan PerpusKu.
        </p>

        <a href="{{ route('books.index') }}" class="book-button">
            Buka Data Buku →
        </a>
    </div>

    <div class="section">
    <h2>Data Buku dari REST API</h2>

    <p id="loading">Memuat data buku...</p>
    <p id="error" style="color:red;"></p>

    <div id="daftar-buku"></div>
</div>

    <div class="section" id="informasi">
        <h2>Informasi Perpustakaan</h2>
        <p>
            PerpusKu merupakan sistem perpustakaan digital
            yang membantu pengelolaan data buku, kategori,
            anggota, dan transaksi peminjaman secara lebih mudah.
        </p>
    </div>

</div>

<script>
    async function tampilkanBuku() {
        const loading = document.getElementById('loading');
        const error = document.getElementById('error');
        const daftar = document.getElementById('daftar-buku');

        try {
            loading.textContent = 'Memuat data buku...';

            const response = await fetch('/api/v1/books', {
    headers: {
        'Accept': 'application/json',
        'Authorization': 'Bearer {{ session("api_token") }}'
    }
});

            if (!response.ok) {
                throw new Error('Gagal mengambil data buku.');
            }

            const hasil = await response.json();

            daftar.innerHTML = '';

            const buku = hasil.data.data ?? hasil.data;

            if (!buku || buku.length === 0) {
                daftar.textContent = 'Belum ada data buku.';
            } else {
                buku.forEach(item => {
                    const div = document.createElement('div');
                    div.style.padding = '12px';
                    div.style.borderBottom = '1px solid #eee';

                    const judul = document.createElement('strong');
                    judul.textContent = item.judul;

                    const penulis = document.createElement('p');
                    penulis.textContent = 'Penulis: ' + item.penulis;

                    const stok = document.createElement('p');
                    stok.textContent = 'Stok: ' + item.stok;

                    div.append(judul, penulis, stok);
                    daftar.appendChild(div);
                });
            }

            loading.textContent = '';

        } catch (err) {
            loading.textContent = '';
            error.textContent = err.message;
        }
    }

    tampilkanBuku();
</script>
</body>
</html>
