
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Menu Kantin</title>
</head>
<body>

    <h1>Sistem Menu Kantin</h1>
    <p>Pengelolaan Data Menu Kantin Kampus</p>

    @if (session('berhasil'))
        <p>{{ session('berhasil') }}</p>
    @endif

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

    <hr>

    <h2>Tambah Menu</h2>

    <form action="/menu" method="POST">
        @csrf

        <p>
            <label>Kode Menu</label><br>
            <input type="text" name="kode_menu"
                value="{{ old('kode_menu') }}"
                maxlength="10" required>
        </p>

        <p>
            <label>Nama Menu</label><br>
            <input type="text" name="nama_menu"
                value="{{ old('nama_menu') }}"
                required>
        </p>

        <p>
            <label>Barcode</label><br>
            <input type="text" name="barcode"
                value="{{ old('barcode') }}"
                required>
        </p>

        <p>
            <label>Harga</label><br>
            <input type="number" name="harga"
                value="{{ old('harga') }}"
                min="1000" max="100000" required>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori_menu_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach ($daftarKategori as $kategori)
                    <option value="{{ $kategori['id'] }}"
                        {{ (string) old('kategori_menu_id') === (string) $kategori['id'] ? 'selected' : '' }}>
                        {{ $kategori['nama_kategori'] }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Simpan Menu</button>
    </form>

    <hr>

    <h2>Pencarian dan Filter Menu</h2>

    <form action="/menu" method="GET">
        <p>
            <label>Kata Kunci</label><br>
            <input type="text" name="q"
                value="{{ $keyword }}"
                placeholder="Kode, nama, atau barcode">
        </p>

        <p>
            <label>Filter Kategori</label><br>
            <select name="kategori_menu_id">
                <option value="">Semua Kategori</option>

                @foreach ($daftarKategori as $kategori)
                    <option value="{{ $kategori['id'] }}"
                        {{ (string) $kategoriId === (string) $kategori['id'] ? 'selected' : '' }}>
                        {{ $kategori['nama_kategori'] }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Cari / Filter</button>
        <a href="/menu">Reset</a>
    </form>

    <hr>

    <h2>Daftar Menu Kantin</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Menu</th>
                <th>Nama Menu</th>
                <th>Barcode</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Status Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarMenu as $index => $menu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $menu['kode_menu'] }}</td>
                    <td>{{ $menu['nama_menu'] }}</td>
                    <td>{{ $menu['barcode'] }}</td>
                    <td>Rp{{ number_format($menu['harga'], 0, ',', '.') }}</td>
                    <td>{{ $menu['nama_kategori'] }}</td>
                    <td>{{ statusHarga($menu['harga']) }}</td>

                    <td>
                        <a href="/menu/{{ $menu['id'] }}/edit">
                            Edit
                        </a>

                        <form action="/menu/{{ $menu['id'] }}"
                            method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Data menu tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
