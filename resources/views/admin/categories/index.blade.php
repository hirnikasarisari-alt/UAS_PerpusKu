<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - PerpusKu</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #FFF9F5;
            color: #444;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h2 {
            color: #526E57;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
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
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #DDEEDB;
            color: #405D44;
        }

        .success, .error {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .success {
            background: #DDEEDB;
        }

        .error {
            background: #f5d0d0;
            color: #8b2929;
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
            <h2>Data Kategori</h2>
            <p>Kelola kategori buku PerpusKu.</p>
        </div>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-detail">
                Dashboard
            </a>

            <a href="{{ route('categories.create') }}" class="btn btn-add">
                + Tambah Kategori
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('categories.index') }}" method="GET" class="search">
        <input type="text" name="search"
               placeholder="Cari nama kategori..."
               value="{{ request('search') }}">

        <button type="submit" class="btn btn-detail">Cari</button>

        <a href="{{ route('categories.index') }}">Reset</a>
    </form>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                        <td>{{ $category->nama_kategori }}</td>
                        <td>{{ $category->deskripsi ?? '-' }}</td>
                        <td>{{ $category->books_count }}</td>
                        <td>
                            <a href="{{ route('categories.show', $category->id) }}"
                               class="btn btn-detail">Detail</a>

                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="btn btn-edit">Edit</a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $categories->links() }}
        </div>
    </div>

</div>
</body>
</html>
