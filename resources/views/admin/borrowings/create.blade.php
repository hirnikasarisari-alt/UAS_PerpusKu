<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Peminjaman</title>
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
        label { display: block; margin-top: 15px; }
        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }
        button { background: #DDEEDB; }
        a { background: #F7DCE8; color: #333; }
        .error { color: red; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Peminjaman Buku</h2>

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <label>Nama Anggota</label>
        <select name="member_id" required>
            <option value="">-- Pilih Anggota --</option>
            @foreach($members as $member)
                <option value="{{ $member->id }}"
                    {{ old('member_id') == $member->id ? 'selected' : '' }}>
                    {{ $member->nama }} ({{ $member->nomor_anggota }})
                </option>
            @endforeach
        </select>
        @error('member_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Judul Buku</label>
        <select name="book_ids[]" required>
            <option value="">-- Pilih Buku --</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}"
                    {{ old('book_ids.0') == $book->id ? 'selected' : '' }}>
                    {{ $book->judul }} (Stok: {{ $book->stok }})
                </option>
            @endforeach
        </select>
        @error('book_ids')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Jumlah Buku</label>
        <input type="number" name="jumlah[]" min="1" max="3"
               value="{{ old('jumlah.0', 1) }}" required>
        @error('jumlah.0')
            <div class="error">{{ $message }}</div>
        @enderror

        <p>Jatuh tempo peminjaman adalah 7 hari setelah tanggal pinjam.</p>

        <button type="submit">Simpan Peminjaman</button>
        <a href="{{ route('borrowings.index') }}">Kembali</a>
    </form>
</div>
</body>
</html>
