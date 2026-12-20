
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - PerpusKu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FFF9F5;
            padding: 30px;
            color: #444;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h2 {
            color: #526E57;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #718B75;
            color: white;
        }

        a {
            background: #F7DCE8;
            color: #80566A;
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

    <h2>Tambah Kategori</h2>
    <p>Masukkan kategori buku baru.</p>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori"
               value="{{ old('nama_kategori') }}"
               placeholder="Contoh: Teknologi">

        @error('nama_kategori')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4"
                  placeholder="Masukkan deskripsi kategori">{{ old('deskripsi') }}</textarea>

        @error('deskripsi')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Simpan Kategori</button>

        <a href="{{ route('categories.index') }}">Kembali</a>
    </form>

</div>
</body>
</html>
