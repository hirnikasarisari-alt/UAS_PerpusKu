<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - PerpusKu</title>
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

        h2 {
            color: #718B75;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #718B75;
            color: white;
        }

        a {
            background: #F7DCE8;
            color: #8A526A;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Buku</h2>
    <p>Masukkan informasi buku yang akan ditambahkan.</p>

    <form action="{{ route('books.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <label>Judul Buku</label>
        <input type="text" name="judul" value="{{ old('judul') }}">
        @error('judul') <div class="error">{{ $message }}</div> @enderror

        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis') }}">
        @error('penulis') <div class="error">{{ $message }}</div> @enderror

        <label>Kategori</label>
        <select name="category_id">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="error">{{ $message }}</div> @enderror

        <label>Penerbit</label>
        <select name="publisher_id">
            <option value="">-- Pilih Penerbit --</option>
            @foreach($publishers as $publisher)
                <option value="{{ $publisher->id }}"
                    {{ old('publisher_id') == $publisher->id ? 'selected' : '' }}>
                    {{ $publisher->nama_penerbit }}
                </option>
            @endforeach
        </select>
        @error('publisher_id') <div class="error">{{ $message }}</div> @enderror

        <label>ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn') }}">
        @error('isbn') <div class="error">{{ $message }}</div> @enderror

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit"
               value="{{ old('tahun_terbit') }}" min="1000" max="9999">
        @error('tahun_terbit') <div class="error">{{ $message }}</div> @enderror

        <label>Stok Buku</label>
        <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0">
        @error('stok') <div class="error">{{ $message }}</div> @enderror

        <label>Cover Buku (JPG/PNG, maksimal 2 MB)</label>
        <input type="file" name="cover" accept=".jpg,.jpeg,.png">
        @error('cover') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Simpan Buku</button>
        <a href="{{ route('books.index') }}">Kembali</a>
    </form>
</div>

</body>
</html>
