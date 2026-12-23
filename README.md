# Sistem Manajemen Pegawai dan Gudang

Aplikasi web berbasis PHP native dan MySQL untuk membantu pengelolaan pegawai, absensi, barang, dan transaksi gudang. Aplikasi ini membedakan hak akses superadmin, admin, dan pegawai biasa agar setiap pengguna hanya membuka menu sesuai perannya.

## Fitur utama

- Login pengguna dengan pembagian peran superadmin, admin, dan pegawai biasa
- Dashboard ringkasan aplikasi
- Pencatatan dan rekap absensi pegawai
- Pengelolaan data pegawai
- Pengelolaan barang dan kategori barang
- Pembuatan barcode barang
- Pencatatan transaksi barang
- Laporan absensi dan data operasional
- Pengelolaan akun pengguna dan penautan akun dengan data pegawai
- Catatan aktivitas pengguna
- Cadangan data melalui modul pengguna
- Pengelolaan profil pengguna

## Teknologi

- PHP native
- MySQL atau MariaDB
- HTML
- CSS
- JavaScript

## Cara menjalankan secara lokal

1. Jalankan Apache dan MySQL melalui XAMPP atau server lokal lain.
2. Salin proyek ini ke folder `htdocs` dengan nama `gudang_pegawai_app`.
3. Buat database MySQL bernama `gudang_pegawai_app`.
4. Impor berkas `database/gudang_pegawai_app.sql` ke database tersebut melalui phpMyAdmin.
5. Sesuaikan nilai `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` pada `config/database.php` dengan pengaturan MySQL lokal.
6. Buka `http://localhost/gudang_pegawai_app` di peramban.

Akun awal dibuat melalui data pada database. Kredensial tidak dicantumkan dalam repositori ini. Hubungi pemilik proyek bila memerlukan akses demo.

## Struktur folder

```text
.
├── assets/             CSS, JavaScript, dan gambar pendukung
├── config/             Konfigurasi database dan sesi
├── database/           Berkas SQL database
├── includes/           Bagian tampilan yang dipakai bersama
├── modules/
│   ├── absensi/        Pencatatan dan rekap absensi
│   ├── barang/         Data barang dan barcode
│   ├── laporan/        Laporan aplikasi
│   ├── pegawai/        Data pegawai
│   ├── profil/         Profil pengguna
│   ├── transaksi/      Transaksi barang
│   └── user/           Akun, catatan aktivitas, dan cadangan
├── dashboard.php       Halaman dashboard
├── index.php           Pintu masuk aplikasi
└── login.php           Halaman login
```

## Catatan

Data yang disertakan dalam proyek ini merupakan data dummy untuk keperluan demo dan pembelajaran. Ganti data awal dan sesuaikan konfigurasi database sebelum aplikasi digunakan pada lingkungan sebenarnya.

## Lisensi

Hak cipta proyek ini dilindungi. Ketentuan penggunaan dapat dibaca pada berkas [LICENSE](LICENSE).
