
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kategori</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            padding: 30px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }
        h2 { color: #718B75; }
        .detail {
            padding: 12px;
            margin-top: 10px;
            background: #DDEEDB;
            border-radius: 6px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #F7DCE8;
            color: #333;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Detail Kategori</h2>

    <div class="detail">
        <strong>Nama Kategori:</strong>
        {{ $category->nama_kategori }}
    </div>

    <div class="detail">
        <strong>Deskripsi:</strong>
        {{ $category->deskripsi ?? 'Tidak ada deskripsi' }}
    </div>

    <div class="detail">
        <strong>Jumlah Buku:</strong>
        {{ $category->books->count() }}
    </div>

    <h3>Daftar Buku</h3>

    @forelse($category->books as $book)
        <div class="detail">
            {{ $book->judul }} — {{ $book->penulis }}
        </div>
    @empty
        <p>Belum ada buku dalam kategori ini.</p>
    @endforelse

    <a href="{{ route('categories.index') }}">Kembali</a>
</div>
</body>
</html>
