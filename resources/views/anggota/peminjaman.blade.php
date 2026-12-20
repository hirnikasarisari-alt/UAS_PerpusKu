<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman Saya</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            padding: 25px;
        }
        .container {
            max-width: 1000px;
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
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th { background: #DDEEDB; }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #F7DCE8;
            color: #333;
            text-decoration: none;
            border-radius: 6px;
        }
        .success { color: green; }
    </style>
</head>
<body>
<div class="container">

    <h2>📚 Peminjaman Saya</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('anggota.katalog') }}" class="btn">
        Lihat Katalog Buku
    </a>

    <a href="{{ route('anggota.dashboard') }}" class="btn">
        Dashboard
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>

        <tbody>
            @forelse($borrowings as $borrowing)
                @foreach($borrowing->details as $detail)
                    <tr>
                        <td>{{ $loop->parent->iteration }}</td>
                        <td>{{ $detail->book->judul }}</td>
                        <td>{{ $borrowing->tanggal_pinjam->format('d-m-Y') }}</td>
                        <td>{{ $borrowing->tanggal_jatuh_tempo->format('d-m-Y') }}</td>
                        <td>
                            {{ $borrowing->tanggal_kembali
                                ? $borrowing->tanggal_kembali->format('d-m-Y')
                                : 'Belum dikembalikan' }}
                        </td>
                        <td>{{ ucfirst($borrowing->status) }}</td>
                        <td>
                            Rp{{ number_format($detail->denda, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Kamu belum memiliki riwayat peminjaman.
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
