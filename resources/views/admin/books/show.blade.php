
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - PerpusKu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            padding: 30px;
            color: #444;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h2 { color: #718B75; }

        .detail {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .detail strong {
            display: inline-block;
            width: 160px;
        }

        .cover {
            max-width: 180px;
            max-height: 250px;
            object-fit: contain;
            display: block;
            margin: 15px 0;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            background: #F7DCE8;
            color: #8A526A;
            border-radius: 7px;
            text-decoration: none;
        }

        .edit {
            background: #718B75;
            color: white;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>Detail Buku</h2>
    <p>Informasi lengkap koleksi buku PerpusKu.</p>

    @if($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}"
             alt="Cover {{ $book->judul }}" class="cover">
    @endif

    <div class="detail">
        <strong>Judul Buku</strong>
        {{ $book->judul }}
    </div>

    <div class="detail">
        <strong>Penulis</strong>
        {{ $book->penulis }}
    </div>

    <div class="detail">
        <strong>Kategori</strong>
        {{ $book->category->nama_kategori }}
    </div>

    <div class="detail">
        <strong>Penerbit</strong>
        {{ $book->publisher->nama_penerbit }}
    </div>

    <div class="detail">
        <strong>ISBN</strong>
        {{ $book->isbn }}
    </div>

    <div class="detail">
        <strong>Tahun Terbit</strong>
        {{ $book->tahun_terbit }}
    </div>

    <div class="detail">
        <strong>Stok</strong>
        {{ $book->stok }}
    </div>

    <div class="detail">
        <strong>Deskripsi</strong>
        {{ $book->deskripsi ?? '-' }}
    </div>

    <a href="{{ route('books.index') }}">Kembali</a>
    <a href="{{ route('books.edit', $book->id) }}" class="edit">
        Edit Buku
    </a>

</div>
</body>
</html>
