# Aplikasi Peminjaman Alat

Aplikasi web untuk mengelola peminjaman, pengembalian, dan inventaris alat sekolah. Dibangun dengan **Laravel 12**, **Filament 4.12**, **Livewire**, **Filament Shield**, dan **Spatie Activitylog**.

Panel admin (`/admin`) menggunakan tema gelap bergaya Linear: permukaan gelap, garis tipis, aksen lavender, dan font Inter lokal. Seluruh antarmuka berbahasa Indonesia.

## Fitur

- **Dashboard operasional**: ringkasan total alat, stok tersedia, sedang dipinjam, menunggu persetujuan, keterlambatan, dan total denda; grafik tren peminjaman 7 hari; komposisi status; daftar peminjaman terbaru, perlu tindakan, dan stok menipis.
- **Peminjaman**: alur pengajuan hingga pengembalian (dipesan, dipinjam, verifikasi, dikembalikan, dibatalkan), filter status dan keterlambatan, aksi cepat, serta pembatasan data agar siswa hanya melihat peminjamannya sendiri.
- **Pengembalian alat**: pencatatan kondisi alat saat kembali (baik/rusak) beserta denda kerusakan.
- **Manajemen aset**: data aset dan kategori, stok (baik, rusak, dipinjam, hilang, tersedia, total), foto, harga pembelian, tahun pengadaan, dan sumber dana.
- **Data akademik**: siswa, kelas, dan jurusan.
- **Pengguna & akses**: manajemen pengguna dan peran dengan permission Filament Shield (`super_admin`, `staff`, `student`, `panel_user`).
- **Log aktivitas**: riwayat pembuatan, perubahan, dan penghapusan data.
- **Tema**: mode gelap sebagai bawaan dan mode terang, tanpa shadow/gradient, responsif, serta menghormati `prefers-reduced-motion`.

## Kebutuhan

- PHP 8.2+ (disarankan 8.3) beserta ekstensi umum Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, dll.)
- Composer
- MySQL / MariaDB (database default: `db_peminjaman`)
- Node.js & NPM (opsional, untuk build aset frontend)
- Laragon, XAMPP, atau web server lain

## Instalasi

```bash
composer install

# Salin konfigurasi environment
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Sesuaikan `.env`, terutama:

```dotenv
APP_URL=http://localhost:8004

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_peminjaman
DB_USERNAME=root
DB_PASSWORD=
```

Siapkan database lalu jalankan migrasi:

```bash
php artisan migrate
php artisan storage:link   # agar foto alat yang diunggah dapat diakses publik
```

Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000/admin` (atau sesuai `APP_URL`). Halaman login berada di `/admin/login`.

### Menyiapkan akun & peran

Database kosong belum memiliki pengguna. Anda dapat:

1. Membuat akun demo beserta peran dan permission-nya:

```bash
php artisan db:seed --class=DemoAccountSeeder
```

Seeder ini bersifat idempoten dan membuat peran `super_admin`, `staff`, `student`, `panel_user`, permission Filament Shield, serta akun demo berikut (kata sandi demo tidak ditulis di repositori ini):

- `admin@sekolah.test` — `super_admin`
- `staff@sekolah.test` — `staff`
- `siswa1@sekolah.test` s/d `siswa6@sekolah.test` — `student`

2. Mengimpor dump database lama di `Dokum/database/lat1.sql` ke database `db_peminjaman`, lalu login dengan akun yang ada di dalamnya; atau
3. Membuat pengguna baru, lalu mengatur peran dan permission melalui Filament Shield:

```bash
php artisan shield:generate --all
php artisan shield:super-admin   # pilih user yang akan dijadikan super admin
```

## Peran

| Peran | Ringkasan |
| --- | --- |
| `super_admin` | Akses penuh ke seluruh panel dan pengaturan peran. |
| `staff` | Mengelola persetujuan/verifikasi peminjaman, pengembalian, dan melihat data operasional sesuai permission. |
| `student` | Mengajukan peminjaman dan melihat data peminjaman miliknya sendiri. |
| `panel_user` | Akses dasar panel dengan permission tambahan sesuai pengaturan. |

## Tema & Kustomisasi

- `public/css/filament/linear.css` — token warna dan override komponen Filament (tanpa layer Tailwind agar dapat menimpa `@layer utilities`). Dimuat lewat panel di `app/Providers/Filament/AdminPanelProvider.php`.
- Palet utama: canvas `#010102`, surface `#0f1011`/`#141516`/`#18191a`, hairline `#23252a`/`#34343a`, teks `#f7f8f8`, aksen lavender `#5e6ad2`, sukses `#27a644`, info `#4ea7fc`, peringatan `#f2c94c`, bahaya `#eb5757`.
- Font Inter dimuat secara lokal dari aset Filament (tanpa CDN).
- `app/Http/Middleware/SetLocale.php` memaksa locale aplikasi dan Carbon ke `id` untuk panel admin, tanpa mengubah `APP_LOCALE` di `.env`.
- `app/Support/TicketStatus.php` dan `app/Support/AssetCondition.php` — label dan warna status peminjaman serta kondisi alat.

## Struktur Utama

```text
app/
├─ Filament/
│  ├─ Pages/
│  │  ├─ Dashboard.php          # Dashboard kustom (hero + widget)
│  │  └─ Auth/Login.php         # Halaman login berbahasa Indonesia
│  ├─ Resources/                # Activities, AssetReturns, Assets, Categories,
│  │                            # Classrooms, Majors, Roles, Students, Tickets, Users
│  └─ Widgets/                  # Statistik, grafik, dan tabel ringkasan dashboard
├─ Http/Middleware/SetLocale.php
└─ Support/                     # Helper label/warna status dan kondisi

public/css/filament/linear.css  # Tema Linear
resources/views/filament/pages/dashboard-hero.blade.php
Dokum/                          # Dokumentasi, screenshot, dan dump database lama
```

## Catatan

- Akun demo dibuat dengan `php artisan db:seed --class=DemoAccountSeeder`; kata sandinya tidak ditulis di repositori ini.
- `Dokum/database/lat1.sql` adalah dump database lama dan menggunakan sintaks MySQL. Migrasi `add_cancelled_to_tickets_status_enum` juga khusus MySQL, sehingga tidak dijalankan pada pengujian sqlite in-memory.
- Mode gelap aktif secara default; pengguna dapat berganti tema lewat menu pengguna di pojok kanan atas.
