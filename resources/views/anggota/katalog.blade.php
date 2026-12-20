<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku PerpusKu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            padding: 25px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
        }
        h2 { color: #718B75; }
        .books {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }
        .card {
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #ddd;
        }
        .card img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .cover-empty {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #DDEEDB;
            border-radius: 8px;
            color: #718B75;
        }
        .card h3 { color: #718B75; }
        .stock { color: green; }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #F7DCE8;
            color: #333;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📚 Katalog Buku PerpusKu</h2>
    <p>Temukan buku yang ingin kamu baca.</p>

    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

    <a href="{{ route('anggota.dashboard') }}" class="btn">
        Kembali ke Dashboard
    </a>

    <div class="books">
        @forelse($books as $book)
            <div class="card">
                @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}"
                         alt="{{ $book->judul }}">
                @else
                    <div class="cover-empty">Tidak ada cover</div>
                @endif

                <h3>{{ $book->judul }}</h3>
                <p>Penulis: {{ $book->penulis }}</p>
                <p>Kategori: {{ $book->category->nama_kategori }}</p>
                <p>Penerbit: {{ $book->publisher->nama_penerbit }}</p>
                <p class="stock">Stok tersedia: {{ $book->stok }}</p>
                @if($book->stok > 0)
    <form action="{{ route('anggota.pinjam', $book->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin meminjam buku ini?')">
        @csrf

        <button type="submit"
                style="background:#DDEEDB;
                padding:10px 15px;
                border:0;
                border-radius:6px;
                cursor:pointer;">
            Pinjam Buku
        </button>
    </form>
@endif
            </div>
        @empty
            <p>Belum ada buku yang tersedia.</p>
        @endforelse
    </div>

    <div style="margin-top:25px">
        {{ $books->links() }}
    </div>
</div>
</body>
</html>
