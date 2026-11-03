# Sistem Menu Kantin – Paket 2 Tipe E

## Praktikum Pemrograman Web

Aplikasi Sistem Menu Kantin merupakan project praktikum Pemrograman Web yang dikembangkan menggunakan Laravel dan MySQL.

### Identitas Praktikan

- Nama: Velano Esbi Parsaoran Gultom
- NIM: 2401020128
- Program Studi: Teknik Informatika
- Universitas: Universitas Maritim Raja Ali Haji

### Deskripsi

Aplikasi ini digunakan untuk mengelola data menu kantin, termasuk kode menu, nama menu, barcode, harga, dan kategori.

### Fitur

1. Menampilkan data menu.
2. Menambahkan data menu.
3. Mengubah data menu.
4. Menghapus data menu.
5. Pencarian berdasarkan kode, nama, dan barcode.
6. Filter kategori.
7. Validasi data.
8. Status harga Premium dan Reguler.
9. PDO Prepared Statement.
10. Error Handling.

### Teknologi

- PHP 8.3
- Laravel
- MySQL
- Laragon
- Git
- GitHub

### Database

Nama database: `menu_kantin_2401020128`

Tabel:
- `kategori_menu`
- `menu`

File SQL: `database/menu_kantin.sql`

### Cara Menjalankan

1. Clone repository.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Sesuaikan konfigurasi database.
5. Buat database MySQL.
6. Jalankan `php artisan key:generate`.
7. Import file SQL.
8. Jalankan `php artisan serve`.
9. Buka `http://127.0.0.1:8000/menu`.

## Struktur Database

Aplikasi menggunakan dua tabel utama:

1. `kategori_menu`: menyimpan kategori makanan dan minuman.
2. `menu`: menyimpan informasi menu, kode, barcode, harga, dan kategori.

Relasi kedua tabel menggunakan konsep one-to-many.

## Aturan Status Harga

Status harga ditentukan berdasarkan nilai harga menu:

- Premium: harga Rp20.000 atau lebih.
- Reguler: harga di bawah Rp20.000.

## Fitur Pencarian dan Filter

Pencarian dapat dilakukan berdasarkan:
- Kode menu.
- Nama menu.
- Barcode.

Filter menu dapat dilakukan berdasarkan kategori makanan atau minuman.