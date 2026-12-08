# Urban Access Invoice

Aplikasi internal untuk mengelola data pelanggan Urban Access dan proses penagihan invoice.

## Fitur

- Login administrator untuk mengakses aplikasi.
- Pengelolaan data pelanggan, termasuk tambah, lihat, ubah, dan hapus.
- Impor serta ekspor data pelanggan melalui Excel.
- Pembuatan invoice per pelanggan atau sekaligus berdasarkan area dan periode.
- Pratinjau, unduh PDF, dan pembaruan status pembayaran invoice.
- Navigasi responsif untuk layar desktop dan ponsel.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL
- Vite 8, Tailwind CSS 4
- Dompdf untuk dokumen PDF dan PhpSpreadsheet untuk file Excel

## Persiapan

Pastikan PHP, Composer, Node.js/npm, dan MySQL tersedia. Ekstensi PHP yang dibutuhkan Laravel, Dompdf, dan PhpSpreadsheet juga harus aktif.

## Instalasi lokal

Jalankan perintah berikut dari folder proyek. Contoh penyalinan `.env` menggunakan PowerShell:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database pada `.env` (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`). Setelah database dibuat, jalankan migrasi dan data awal:

```powershell
php artisan migrate --seed
```

Seeder membuat akun administrator awal `admin@urbanaccess.id` dengan kata sandi `password`. Ganti kata sandi awal sebelum aplikasi digunakan bersama atau dibuka ke jaringan.

Pasang dan build aset frontend:

```powershell
npm install
npm run build
```

Di PowerShell, jika kebijakan eksekusi memblokir `npm.ps1`, jalankan `npm.cmd install` dan `npm.cmd run build`.

Jalankan server lokal:

```powershell
php artisan serve
```

Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`, kemudian masuk dengan akun administrator.

## Pengembangan frontend

Jalankan Laravel dan Vite di terminal terpisah:

```powershell
php artisan serve
```

```powershell
npm run dev
```

Untuk memakai hasil build, hentikan server Vite agar file `public/hot` tidak tertinggal, lalu jalankan `npm run build`.

## Akses melalui devtunnel

Untuk mengekspos server Laravel melalui tunnel, ikat server ke semua antarmuka jaringan dan port yang diteruskan tunnel. Contoh menggunakan port `8000`:

```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

Pastikan devtunnel meneruskan port `8000`. Untuk mode hasil build, jalankan `npm run build` dan pastikan `public/hot` tidak ada. Jika URL aplikasi berubah, sesuaikan `APP_URL` pada `.env`, kemudian bersihkan cache konfigurasi:

```powershell
php artisan optimize:clear
```

URL tunnel dapat berubah. Gunakan URL tunnel yang aktif saat mengatur `APP_URL`.

## Pengujian

Jalankan suite tes aplikasi dengan:

```powershell
php artisan test --compact
```

## Struktur utama

- `app/Http/Controllers`: autentikasi dan alur pelanggan/invoice.
- `app/Models`: model pelanggan, layanan, dan invoice.
- `database/migrations`: struktur tabel.
- `database/seeders`: akun awal dan katalog layanan.
- `resources/views`: antarmuka Blade.
- `resources/css` dan `resources/js`: aset frontend Vite.
- `routes/web.php`: rute aplikasi.
