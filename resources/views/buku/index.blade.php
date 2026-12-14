
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku</title>
</head>
<body>

    <h1>Daftar Buku</h1>

    <p>
        Masuk sebagai {{ auth()->user()->name }}
        ({{ auth()->user()->role }})
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    @can('kelola-buku')
        <p>
            <a href="{{ route('buku.create') }}">
                Tambah Buku
            </a>
        </p>
    @endcan

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    {{-- Form pencarian dan filter --}}
    <h3>Pencarian Buku</h3>

    <form method="GET" action="{{ route('buku.index') }}">

        <div>
            <label for="cari">Cari Judul Buku:</label><br>

            <input
                type="text"
                id="cari"
                name="cari"
                value="{{ request('cari') }}"
                maxlength="100"
                placeholder="Masukkan judul buku"
            >
        </div>

        <br>

        <div>
            <label for="kategori_id">Filter Kategori:</label><br>

            <select name="kategori_id" id="kategori_id">
                <option value="">Semua Kategori</option>

                @foreach ($kategoris as $kategori)
                    <option
                        value="{{ $kategori->id }}"
                        @selected(
                            (string) request('kategori_id') ===
                            (string) $kategori->id
                        )
                    >
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <button type="submit">Terapkan Filter</button>

        <a href="{{ route('buku.index') }}">Reset</a>

    </form>

    <hr>

    <h3>Hasil Daftar Buku</h3>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Kategori</th>

                @can('kelola-buku')
                    <th>Aksi</th>
                @endcan
            </tr>
        </thead>

        <tbody>

            @forelse ($bukus as $buku)

                <tr>
                    <td>{{ $buku->kode }}</td>

                    <td>{{ $buku->judul }}</td>

                    <td>{{ $buku->kategori?->nama ?? '-' }}</td>

                    @can('kelola-buku')
                        <td>
                            <a href="{{ route('buku.edit', $buku) }}">
                                Ubah
                            </a>

                            <form
                                method="POST"
                                action="{{ route('buku.destroy', $buku) }}"
                                style="display:inline"
                                onsubmit="return confirm('Yakin ingin menghapus buku ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endcan
                </tr>

            @empty

                <tr>
                    <td colspan="4">
                        Buku tidak ditemukan.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    @if ($errors->any())
        <div>
            <h3>Terjadi kesalahan:</h3>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

</body>
</html>
