
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h1>Edit Data Mahasiswa</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if (session('gagal'))
        <p>{{ session('gagal') }}</p>
    @endif

    <form action="{{ route('mahasiswa.update', $mahasiswa['id']) }}"
          method="POST">
        @csrf
        @method('PUT')

        <label>NIM</label><br>
        <input type="text" name="nim"
               value="{{ old('nim', $mahasiswa['nim']) }}" required>
        <br><br>

        <label>Nama</label><br>
        <input type="text" name="nama"
               value="{{ old('nama', $mahasiswa['nama']) }}" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
               value="{{ old('email', $mahasiswa['email']) }}" required>
        <br><br>

        <label>Usia</label><br>
        <input type="number" name="usia"
               value="{{ old('usia', $mahasiswa['usia']) }}" required>
        <br><br>

        <label>Program Studi</label><br>
        <select name="program_studi_id" required>
            @foreach ($daftarProgramStudi as $prodi)
                <option value="{{ $prodi['id'] }}"
                    {{ old('program_studi_id', $mahasiswa['program_studi_id']) == $prodi['id'] ? 'selected' : '' }}>
                    {{ $prodi['nama_prodi'] }}
                </option>
            @endforeach
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('mahasiswa.index') }}">Kembali</a>
    </form>
</body>
</html>
