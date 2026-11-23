
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</title>
</head>
<body>

    <h1>{{ $buku->exists ? 'Edit Data Buku' : 'Tambah Data Buku' }}</h1>

    <a href="{{ route('buku.index') }}">Kembali ke Daftar Buku</a>

    @if ($errors->any())
        <div>
            <h3>Terjadi kesalahan:</h3>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}"
        method="POST"
    >
        @csrf

        @if ($buku->exists)
            @method('PUT')
        @endif

        <div>
            <label for="kode">Kode Buku</label><br>
            <input
                type="text"
                id="kode"
                name="kode"
                value="{{ old('kode', $buku->kode) }}"
                maxlength="10"
                required
            >
        </div>

        <br>

        <div>
            <label for="judul">Judul Buku</label><br>
            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $buku->judul) }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="kategori_id">Kategori Buku</label><br>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach ($kategoris as $kategori)
                    <option
                        value="{{ $kategori->id }}"
                        @selected(old('kategori_id', $buku->kategori_id) == $kategori->id)
                    >
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <button type="submit">
            {{ $buku->exists ? 'Simpan Perubahan' : 'Tambah Buku' }}
        </button>
    </form>

</body>
</html>
