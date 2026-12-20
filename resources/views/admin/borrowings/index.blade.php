<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            padding: 30px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }
        h2 { color: #718B75; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th { background: #DDEEDB; }
        .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #F7DCE8;
            color: #333;
            text-decoration: none;
            border-radius: 6px;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Peminjaman Buku</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <a href="{{ route('borrowings.create') }}" class="btn">
        + Tambah Peminjaman
    </a>

    <a href="{{ route('admin.dashboard') }}" class="btn">
        Kembali ke Dashboard
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Daftar Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td>{{ $loop->iteration + ($borrowings->currentPage() - 1) * $borrowings->perPage() }}</td>
                    <td>{{ $borrowing->member->nama }}</td>
                    <td>{{ $borrowing->tanggal_pinjam->format('d-m-Y') }}</td>
                    <td>{{ $borrowing->tanggal_jatuh_tempo->format('d-m-Y') }}</td>
                    <td>
                        @foreach($borrowing->details as $detail)
                            {{ $detail->book->judul }} ({{ $detail->jumlah }})
                            <br>
                        @endforeach
                    </td>
                    <td>{{ ucfirst($borrowing->status) }}</td>
                    <td>
                        <a href="{{ route('borrowings.show', $borrowing->id) }}"
                           class="btn">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Belum ada data peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px">
        {{ $borrowings->links() }}
    </div>
</div>
</body>
</html>
