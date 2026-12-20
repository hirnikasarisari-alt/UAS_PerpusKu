<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            padding: 30px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }
        h2 { color: #718B75; }
        .detail {
            background: #DDEEDB;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
        }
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
    <h2>Detail Peminjaman</h2>

    <h2>Detail Peminjaman</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<div class="detail">
    <strong>Nama Anggota:</strong>
    {{ $borrowing->member->nama }}
</div>

    <div class="detail">
        <strong>Nama Anggota:</strong>
        {{ $borrowing->member->nama }}
    </div>

    <div class="detail">
        <strong>Nomor Anggota:</strong>
        {{ $borrowing->member->nomor_anggota }}
    </div>

    <div class="detail">
        <strong>Tanggal Pinjam:</strong>
        {{ $borrowing->tanggal_pinjam->format('d-m-Y') }}
    </div>

    <div class="detail">
        <strong>Jatuh Tempo:</strong>
        {{ $borrowing->tanggal_jatuh_tempo->format('d-m-Y') }}
    </div>

    <div class="detail">
        <strong>Tanggal Kembali:</strong>
        {{ $borrowing->tanggal_kembali
            ? $borrowing->tanggal_kembali->format('d-m-Y')
            : 'Belum dikembalikan' }}
    </div>

    <div class="detail">
        <strong>Status:</strong>
        {{ ucfirst($borrowing->status) }}
    </div>

    <h3>Daftar Buku</h3>

    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Jumlah</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowing->details as $detail)
                <tr>
                    <td>{{ $detail->book->judul }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td>Rp{{ number_format($detail->denda, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="detail">
        <strong>Total Denda:</strong>
        Rp{{ number_format($borrowing->total_denda, 0, ',', '.') }}
    </div>

    <a href="{{ route('borrowings.index') }}">Kembali</a>
    @if($borrowing->status === 'dipinjam')
    <form action="{{ route('borrowings.update', $borrowing->id) }}"
          method="POST"
          onsubmit="return confirm('Apakah buku sudah dikembalikan?')">
        @csrf
        @method('PUT')

        <button type="submit"
                style="padding:10px 16px; background:#DDEEDB;
                       border:0; border-radius:6px; cursor:pointer;">
            Proses Pengembalian
        </button>
    </form>
@endif
</div>
</body>
</html>
