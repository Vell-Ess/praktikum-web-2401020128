
<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
</head>
<body>

    <h1>Edit Menu Kantin</h1>

    @if (session('gagal'))
        <p>{{ session('gagal') }}</p>
    @endif

    @if ($errors->any())
        <div>
            <p>Terjadi kesalahan:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/menu/{{ $menu['id'] }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Kode Menu</label><br>
            <input type="text" name="kode_menu"
                value="{{ old('kode_menu', $menu['kode_menu']) }}"
                maxlength="10" required>
        </p>

        <p>
            <label>Nama Menu</label><br>
            <input type="text" name="nama_menu"
                value="{{ old('nama_menu', $menu['nama_menu']) }}"
                required>
        </p>

        <p>
            <label>Barcode</label><br>
            <input type="text" name="barcode"
                value="{{ old('barcode', $menu['barcode']) }}"
                required>
        </p>

        <p>
            <label>Harga</label><br>
            <input type="number" name="harga"
                value="{{ old('harga', $menu['harga']) }}"
                min="1000" max="100000" required>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori_menu_id" required>
                @foreach ($daftarKategori as $kategori)
                    <option value="{{ $kategori['id'] }}"
                        {{ old('kategori_menu_id', $menu['kategori_menu_id']) == $kategori['id'] ? 'selected' : '' }}>
                        {{ $kategori['nama_kategori'] }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Simpan Perubahan</button>
        <a href="/menu">Kembali</a>
    </form>

</body>
</html>
