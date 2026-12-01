# Sistem Presensi Musyawarah

Aplikasi web berbasis Laravel untuk mencatat dan memantau kehadiran peserta dalam kegiatan musyawarah organisasi. Admin mengelola data peserta dan jadwal melalui panel terproteksi, sementara peserta mengisi presensi secara mandiri melalui tautan unik tanpa perlu membuat akun.

---

## Fitur Utama

**Panel Admin**
- Autentikasi berbasis sesi dengan proteksi seluruh route admin
- Dashboard dengan ringkasan statistik: total peserta, total jadwal, jadwal selesai, dan jadwal belum selesai
- Pengelolaan data peserta (CRUD) dengan validasi keunikan SKUO
- Pengelolaan jadwal musyawarah (CRUD) dengan pembaruan status (Selesai/Belum)
- Tampilan data presensi per jadwal beserta ringkasan jumlah Hadir, Tidak Hadir, dan Izin
- Laporan kehadiran dengan filter periode bulanan dan tahunan
- Tautan presensi publik yang dapat disalin langsung dari halaman admin

**Presensi Peserta (Publik)**
- Pengisian presensi melalui tautan unik `/presensi/{jadwal_id}` tanpa login
- Pencatatan timestamp pengisian secara otomatis dari waktu server
- Pencegahan duplikasi presensi untuk kombinasi peserta dan jadwal yang sama
- Halaman konfirmasi setelah presensi berhasil disimpan
- Halaman 404 informatif untuk tautan jadwal yang tidak valid

**Integritas Data**
- Cascade delete: menghapus jadwal atau peserta otomatis menghapus data presensi terkait
- Unique constraint pada kombinasi `peserta_id` dan `jadwal_id` di level database
- Perhitungan statistik dan persentase kehadiran secara dinamis tanpa menyimpan nilai agregat

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 12 (PHP >= 8.2) |
| Frontend Framework | Bootstrap 5 |
| Template Engine | Blade |
| Database | SQLite (development) / MySQL (production) |
| Build Tool | Vite + Tailwind CSS |
| Autentikasi | Laravel Session-based Auth |
| Testing | PHPUnit 11 |

---

## Instalasi dan Menjalankan Proyek

### Prasyarat

- PHP >= 8.2
- Composer
- Node.js >= 18 dan npm
- SQLite (untuk development) atau MySQL (untuk production)

### Langkah Instalasi

**1. Clone repositori**

```bash
git clone <url-repositori>
cd sistem-presensi-musyawarah
```

**2. Instal dependensi PHP**

```bash
composer install
```

**3. Salin file konfigurasi environment**

```bash
cp .env.example .env
```

**4. Generate application key**

```bash
php artisan key:generate
```

**5. Konfigurasi database**

Untuk SQLite (default, tidak perlu konfigurasi tambahan):

```bash
touch database/database.sqlite
```

Untuk MySQL, ubah bagian berikut di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

**6. Jalankan migrasi dan seeder**

```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

**7. Instal dependensi frontend dan build aset**

```bash
npm install
npm run build
```

**8. Jalankan server development**

```bash
php artisan serve
```

Aplikasi dapat diakses di `http://localhost:8000`.

### Akun Admin Default

Setelah menjalankan seeder, gunakan kredensial berikut untuk login:

| Field | Nilai |
|---|---|
| Username | `admin` |
| Password | `admin123` |

Ganti password default setelah login pertama kali.

### Menjalankan dengan Satu Perintah (Opsional)

Composer menyediakan skrip `setup` yang menjalankan seluruh proses instalasi sekaligus:

```bash
composer run setup
```

---

## Struktur Folder

```
sistem-presensi-musyawarah/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php          # Login dan logout admin
│   │       ├── DashboardController.php     # Statistik ringkasan
│   │       ├── PesertaController.php       # CRUD data peserta
│   │       ├── JadwalController.php        # CRUD jadwal musyawarah
│   │       ├── PresensiController.php      # Form publik & tampilan admin
│   │       └── LaporanController.php       # Laporan kehadiran
│   ├── Models/
│   │   ├── User.php
│   │   ├── Peserta.php
│   │   ├── Jadwal.php
│   │   └── Presensi.php
│   └── Providers/
├── database/
│   ├── migrations/                         # Skema tabel database
│   ├── seeders/
│   │   └── AdminSeeder.php                 # Data akun admin awal
│   └── factories/                          # Factory untuk testing
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── peserta/                    # index, create, edit
│       │   ├── jadwal/                     # index, create, edit
│       │   ├── presensi/                   # index
│       │   └── laporan/                    # index
│       ├── auth/
│       │   └── login.blade.php
│       ├── public/
│       │   └── presensi/                   # form, sukses
│       ├── layouts/
│       │   └── app.blade.php               # Layout utama admin
│       └── errors/                         # Halaman 404, 403, 500
├── routes/
│   └── web.php                             # Definisi seluruh route
├── public/                                 # Entry point aplikasi
├── .env.example                            # Template konfigurasi environment
└── composer.json
```

---

## Alur Penggunaan

**Admin:**
1. Login melalui `/login`
2. Tambah data peserta di menu Peserta
3. Buat jadwal musyawarah di menu Jadwal
4. Salin tautan presensi dari halaman detail jadwal dan bagikan ke peserta
5. Pantau kehadiran secara real-time di halaman Data Presensi
6. Tandai jadwal sebagai Selesai setelah musyawarah berakhir
7. Lihat rekap kehadiran di menu Laporan dengan filter bulanan atau tahunan

**Peserta:**
1. Buka tautan presensi yang diberikan admin
2. Isi nama, SKUO/Cabang, dan status kehadiran
3. Submit formulir — sistem mencatat waktu pengisian secara otomatis

---

## Menjalankan Pengujian

```bash
php artisan test
```

Atau menggunakan Composer:

```bash
composer run test
```
