
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

if (!function_exists('statusHarga')) {
    function statusHarga($harga)
    {
        if ($harga >= 20000) {
            return 'Premium';
        }

        return 'Reguler';
    }
}

// READ: Menampilkan menu, pencarian, dan filter kategori.
Route::get('/menu', function (Request $request) {
    try {
        $pdo = app('db')->connection()->getPdo();

        $keyword = trim($request->query('q', ''));
        $kategoriId = $request->query('kategori_menu_id', '');

        $sql = "
            SELECT
                m.id,
                m.kode_menu,
                m.nama_menu,
                m.barcode,
                m.harga,
                m.kategori_menu_id,
                k.nama_kategori
            FROM menu m
            JOIN kategori_menu k
                ON m.kategori_menu_id = k.id
            WHERE 1 = 1
        ";

        $params = [];

        if ($keyword !== '') {
            $sql .= "
                AND (
                    m.kode_menu LIKE :kode
                    OR m.nama_menu LIKE :nama
                    OR m.barcode LIKE :barcode
                )
            ";

            $cari = '%' . $keyword . '%';

            $params['kode'] = $cari;
            $params['nama'] = $cari;
            $params['barcode'] = $cari;
        }

        if ($kategoriId !== '') {
            $sql .= " AND m.kategori_menu_id = :kategori_id";
            $params['kategori_id'] = $kategoriId;
        }

        $sql .= " ORDER BY m.id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $daftarMenu = $stmt->fetchAll(
            \PDO::FETCH_ASSOC
        );

        $stmtKategori = $pdo->prepare(
            "SELECT id, nama_kategori
             FROM kategori_menu
             ORDER BY nama_kategori"
        );

        $stmtKategori->execute();

        $daftarKategori = $stmtKategori->fetchAll(
            \PDO::FETCH_ASSOC
        );

return view('menu.index', compact(
    'daftarMenu',
    'daftarKategori',
    'keyword',
    'kategoriId'
));

    } catch (\Throwable $e) {
        report($e);

        return response(
            'Data menu tidak dapat ditampilkan. Silakan periksa koneksi database.',
            500
        );
    }
});

// CREATE: Menambahkan menu baru.
Route::post('/menu', function (Request $request) {
    $input = [
        'kode_menu' => strip_tags(trim($request->input('kode_menu', ''))),
        'nama_menu' => strip_tags(trim($request->input('nama_menu', ''))),
        'barcode' => strip_tags(trim($request->input('barcode', ''))),
        'harga' => trim($request->input('harga', '')),
        'kategori_menu_id' => trim($request->input('kategori_menu_id', '')),
    ];

    $validator = Validator::make($input, [
        'kode_menu' => [
            'required', 'string', 'size:10',
            'regex:/^[A-Za-z0-9]+$/'
        ],
        'nama_menu' => 'required|string|min:3|max:100',
        'barcode' => 'required|string|min:5|max:30',
        'harga' => 'required|integer|min:1000|max:100000',
        'kategori_menu_id' => 'required|integer|min:1',
    ], [
        'kode_menu.required' => 'Kode menu wajib diisi.',
        'kode_menu.size' => 'Kode menu harus tepat 10 karakter.',
        'kode_menu.regex' => 'Kode menu hanya boleh berisi huruf dan angka.',
        'nama_menu.required' => 'Nama menu wajib diisi.',
        'nama_menu.min' => 'Nama menu minimal 3 karakter.',
        'barcode.required' => 'Barcode wajib diisi.',
        'barcode.min' => 'Barcode minimal 5 karakter.',
        'harga.required' => 'Harga wajib diisi.',
        'harga.integer' => 'Harga harus berupa bilangan bulat.',
        'harga.min' => 'Harga minimal Rp1.000.',
        'harga.max' => 'Harga maksimal Rp100.000.',
        'kategori_menu_id.required' => 'Kategori wajib dipilih.',
    ]);

    if ($validator->fails()) {
        return redirect('/menu')
            ->withErrors($validator)
            ->withInput();
    }

    try {
        $pdo = app('db')->connection()->getPdo();

        // Memeriksa apakah kategori tersedia.
        $cekKategori = $pdo->prepare(
            "SELECT COUNT(*) FROM kategori_menu WHERE id = :id"
        );

        $cekKategori->execute([
            'id' => $input['kategori_menu_id']
        ]);

        if ($cekKategori->fetchColumn() == 0) {
            return redirect('/menu')
                ->withErrors([
                    'kategori_menu_id' => 'Kategori tidak tersedia.'
                ])
                ->withInput();
        }

        // Memeriksa kode menu dan barcode yang duplikat.
        $cekDuplikat = $pdo->prepare(
            "SELECT kode_menu, barcode
             FROM menu
             WHERE kode_menu = :kode OR barcode = :barcode"
        );

        $cekDuplikat->execute([
            'kode' => $input['kode_menu'],
            'barcode' => $input['barcode']
        ]);

        $duplikat = $cekDuplikat->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($duplikat as $data) {
            if ($data['kode_menu'] === $input['kode_menu']) {
                return redirect('/menu')
                    ->withErrors([
                        'kode_menu' => 'Kode menu sudah digunakan.'
                    ])
                    ->withInput();
            }

            if ($data['barcode'] === $input['barcode']) {
                return redirect('/menu')
                    ->withErrors([
                        'barcode' => 'Barcode sudah digunakan.'
                    ])
                    ->withInput();
            }
        }

        // Menyimpan menu menggunakan prepared statement.
        $stmt = $pdo->prepare(
            "INSERT INTO menu
            (kode_menu, nama_menu, barcode, harga,
             kategori_menu_id, created_at, updated_at)
            VALUES
            (:kode, :nama, :barcode, :harga,
             :kategori, NOW(), NOW())"
        );

        $stmt->execute([
            'kode' => $input['kode_menu'],
            'nama' => $input['nama_menu'],
            'barcode' => $input['barcode'],
            'harga' => $input['harga'],
            'kategori' => $input['kategori_menu_id']
        ]);

        return redirect('/menu')
            ->with('berhasil', 'Menu berhasil ditambahkan.');

    } catch (\Throwable $e) {
        report($e);

        return redirect('/menu')
            ->with('gagal', 'Menu gagal ditambahkan. Periksa data dan koneksi database.')
            ->withInput();
    }
});

// FORM EDIT: Menampilkan data yang akan diubah.
Route::get('/menu/{id}/edit', function ($id) {
    try {
        $pdo = app('db')->connection()->getPdo();

        $stmt = $pdo->prepare(
            "SELECT * FROM menu WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        $menu = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$menu) {
            return redirect('/menu')
                ->with('gagal', 'Data menu tidak ditemukan.');
        }

        $stmtKategori = $pdo->prepare(
            "SELECT id, nama_kategori
             FROM kategori_menu
             ORDER BY nama_kategori"
        );

        $stmtKategori->execute();

        $daftarKategori = $stmtKategori->fetchAll(
            \PDO::FETCH_ASSOC
        );

        return view('menu.edit', compact(
            'menu',
            'daftarKategori'
        ));

    } catch (\Throwable $e) {
        report($e);

        return redirect('/menu')
            ->with('gagal', 'Form edit tidak dapat dibuka.');
    }
});

// UPDATE: Memperbarui data menu.
Route::put('/menu/{id}', function (Request $request, $id) {
    $input = [
        'kode_menu' => strip_tags(trim($request->input('kode_menu', ''))),
        'nama_menu' => strip_tags(trim($request->input('nama_menu', ''))),
        'barcode' => strip_tags(trim($request->input('barcode', ''))),
        'harga' => trim($request->input('harga', '')),
        'kategori_menu_id' => trim($request->input('kategori_menu_id', '')),
    ];

    $validator = Validator::make($input, [
        'kode_menu' => [
            'required', 'string', 'size:10',
            'regex:/^[A-Za-z0-9]+$/'
        ],
        'nama_menu' => 'required|string|min:3|max:100',
        'barcode' => 'required|string|min:5|max:30',
        'harga' => 'required|integer|min:1000|max:100000',
        'kategori_menu_id' => 'required|integer|min:1',
    ]);

    if ($validator->fails()) {
        return redirect('/menu/' . $id . '/edit')
            ->withErrors($validator)
            ->withInput();
    }

    try {
        $pdo = app('db')->connection()->getPdo();

        $cekData = $pdo->prepare(
            "SELECT id FROM menu WHERE id = :id"
        );

        $cekData->execute(['id' => $id]);

        if (!$cekData->fetch()) {
            return redirect('/menu')
                ->with('gagal', 'Data menu tidak ditemukan.');
        }

        // Memeriksa kategori.
        $cekKategori = $pdo->prepare(
            "SELECT COUNT(*) FROM kategori_menu WHERE id = :id"
        );

        $cekKategori->execute([
            'id' => $input['kategori_menu_id']
        ]);

        if ($cekKategori->fetchColumn() == 0) {
            return redirect('/menu/' . $id . '/edit')
                ->withErrors([
                    'kategori_menu_id' => 'Kategori tidak tersedia.'
                ])
                ->withInput();
        }

        // Memeriksa duplikat selain data yang sedang diedit.
        $cekDuplikat = $pdo->prepare(
            "SELECT kode_menu, barcode
             FROM menu
             WHERE (kode_menu = :kode OR barcode = :barcode)
             AND id <> :id"
        );

        $cekDuplikat->execute([
            'kode' => $input['kode_menu'],
            'barcode' => $input['barcode'],
            'id' => $id
        ]);

        $duplikat = $cekDuplikat->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($duplikat as $data) {
            if ($data['kode_menu'] === $input['kode_menu']) {
                return redirect('/menu/' . $id . '/edit')
                    ->withErrors([
                        'kode_menu' => 'Kode menu telah digunakan data lain.'
                    ])
                    ->withInput();
            }

            if ($data['barcode'] === $input['barcode']) {
                return redirect('/menu/' . $id . '/edit')
                    ->withErrors([
                        'barcode' => 'Barcode telah digunakan data lain.'
                    ])
                    ->withInput();
            }
        }

        $stmt = $pdo->prepare(
            "UPDATE menu SET
                kode_menu = :kode,
                nama_menu = :nama,
                barcode = :barcode,
                harga = :harga,
                kategori_menu_id = :kategori,
                updated_at = NOW()
             WHERE id = :id"
        );

        $stmt->execute([
            'kode' => $input['kode_menu'],
            'nama' => $input['nama_menu'],
            'barcode' => $input['barcode'],
            'harga' => $input['harga'],
            'kategori' => $input['kategori_menu_id'],
            'id' => $id
        ]);

        return redirect('/menu')
            ->with('berhasil', 'Data menu berhasil diperbarui.');

    } catch (\Throwable $e) {
        report($e);

        return redirect('/menu/' . $id . '/edit')
            ->with('gagal', 'Data menu gagal diperbarui.')
            ->withInput();
    }
});

// DELETE: Menghapus data menu.
Route::delete('/menu/{id}', function ($id) {
    try {
        $pdo = app('db')->connection()->getPdo();

        $stmt = $pdo->prepare(
            "DELETE FROM menu WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() > 0) {
            return redirect('/menu')
                ->with('berhasil', 'Menu berhasil dihapus.');
        }

        return redirect('/menu')
            ->with('gagal', 'Data menu tidak ditemukan.');

    } catch (\Throwable $e) {
        report($e);

        return redirect('/menu')
            ->with('gagal', 'Menu gagal dihapus.');
    }
});
