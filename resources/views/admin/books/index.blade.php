<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - PerpusKu</title>
    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            color: #444;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h2 {
            color: #718B75;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        a, button {
            text-decoration: none;
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-add {
            background: #718B75;
            color: white;
        }

        .btn-detail {
            background: #DDEEDB;
            color: #405D44;
        }

        .btn-edit {
            background: #F7DCE8;
            color: #8A526A;
        }

        .btn-delete {
            background: #f5baba;
            color: #8b2929;
        }

        .search {
            margin-bottom: 20px;
        }

        .search input {
            padding: 10px;
            width: 250px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        .search button {
            background: #DDEEDB;
            color: #405D44;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #DDEEDB;
            color: #405D44;
        }

        .success {
            background: #DDEEDB;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div>
            <h2>Data Buku</h2>
            <p>Kelola koleksi buku PerpusKu.</p>
        </div>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn-detail">
                Dashboard
            </a>
            <a href="{{ route('books.create') }}" class="btn-add">
                + Tambah Buku
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('books.index') }}" method="GET" class="search">
        <input type="text" name="search"
               placeholder="Cari judul, penulis, atau ISBN..."
               value="{{ request('search') }}">
        <button type="submit">Cari</button>
        <a href="{{ route('books.index') }}">Reset</a>
    </form>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Penerbit</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>
                @if($book->cover)
                   <img src="{{ asset('storage/' . $book->cover) }}"
                     alt="Cover Buku"
                     style="width:60px; height:80px; object-fit:cover; border-radius:6px;">
                @else
                   <span style="color:#999;">Tidak ada cover</span>
                @endif
                        </td>

                        <td>{{ $book->judul }}</td>
                        <td>{{ $book->penulis }}</td>
                        <td>{{ $book->category->nama_kategori }}</td>
                        <td>{{ $book->publisher->nama_penerbit }}</td>
                        <td>{{ $book->stok }}</td>
                        <td>
                            <a href="{{ route('books.show', $book->id) }}"
                               class="btn-detail">Detail</a>

                            <a href="{{ route('books.edit', $book->id) }}"
                               class="btn-edit">Edit</a>

                            <form action="{{ route('books.destroy', $book->id) }}"
                                  method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $books->links() }}
        </div>
    </div>

</div>
</body>
</html>
