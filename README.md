# 📚 Jurnal Kelas

Aplikasi web untuk mencatat jurnal kegiatan belajar mengajar di kelas. Dibangun dengan Laravel, dengan dua peran pengguna: **Admin** yang mengelola data master dan seluruh jurnal, serta **Siswa** yang mengisi jurnal kelasnya sendiri.

## Fitur

### Admin
- Mengelola **Data Kelas** (tambah, ubah, hapus)
- Mengelola **Data Mata Pelajaran** (tambah, ubah, hapus)
- Mengelola **Data Siswa** (tambah, ubah, hapus, dengan paginasi)
- Melihat, mengubah, dan menghapus **semua** jurnal

### Siswa
- Membuat jurnal kelas baru
- Melihat jurnal miliknya sendiri
- Mengubah jurnal miliknya sendiri, **hanya dalam 24 jam** setelah dibuat
- Tidak bisa menghapus jurnal dan tidak bisa membuka halaman kelas, mapel, atau siswa

### Umum
- Login, registrasi, reset password, dan pengaturan profil (Laravel Breeze)
- Validasi form dengan pesan error yang tampil di halaman
- Antarmuka responsif dengan Tailwind CSS

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | Blade, Tailwind CSS 3, Alpine.js, Vite |
| Autentikasi | Laravel Breeze |
| Database | SQLite (default), bisa diganti MySQL/PostgreSQL |
| Testing | Pest |
| Code style | Laravel Pint |

## Kebutuhan Sistem

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm

## Instalasi

```bash
# 1. Clone repository
git clone https://github.com/leona280/jurnal_kelas.git
cd jurnal_kelas

# 2. Install dependensi, buat .env, generate key, migrasi, dan build aset
composer run setup

# 3. Isi data awal (membuat akun admin)
php artisan db:seed
```

Jika `composer run setup` tidak berjalan di komputermu, lakukan langkah manual:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
php artisan db:seed
```

## Menjalankan Aplikasi

```bash
composer run dev
```

Lalu buka `http://localhost:8000`. Kalau perintah di atas tidak cocok dengan lingkunganmu, jalankan dua perintah ini di terminal terpisah:

```bash
php artisan serve
npm run dev
```

## Akun Awal

Seeder membuat satu akun admin:

| Email | Password | Role |
|---|---|---|
| `admin@gmail.com` | `12345678` | admin |
| `udinn@gmail.com` | `12345678` | siswa |  

Akun yang mendaftar lewat halaman registrasi otomatis berperan **siswa**.

## Mengatur Akun

### Menjadikan akun sebagai admin

```bash
php artisan tinker --execute 'App\Models\User::where("email", "emailkamu@example.com")->update(["role" => "admin"]);'
```

### Menghubungkan akun siswa dengan data siswa

Akun siswa baru bisa membuat jurnal setelah dihubungkan ke data siswa lewat kolom `users.siswa_id`. Alurnya:

1. Login sebagai admin, lalu tambahkan siswa di menu **Data Siswa** (data kelas dan mapel perlu ada lebih dulu).
2. Hubungkan akun login siswa dengan data siswanya:

```bash
php artisan tinker --execute 'App\Models\User::where("email", "siswa@example.com")->update(["siswa_id" => 1]);'
```

Ganti `1` dengan ID siswa yang sesuai.

## Struktur Database

| Tabel | Keterangan |
|---|---|
| `users` | Akun login, dengan kolom `role` (`admin` / `siswa`) dan `siswa_id` |
| `kelas` | Nama kelas dan jurusan |
| `mapel` | Kode dan nama mata pelajaran |
| `siswa` | NIS, nama, kelas, jenis kelamin, alamat |
| `jurnal` | Catatan jurnal: tanggal, pertemuan, materi, kegiatan, kehadiran siswa, kehadiran guru, keterangan |

Relasi utama:
- Satu `kelas` memiliki banyak `siswa` dan banyak `jurnal`
- Satu `siswa` memiliki satu akun `user` dan banyak `jurnal`
- Satu `jurnal` milik satu `kelas`, satu `mapel`, dan satu `siswa`

## Hak Akses

| Aksi | Admin | Siswa |
|---|:---:|:---:|
| Kelola kelas, mapel, siswa | ✅ | ❌ |
| Lihat daftar jurnal | Semua | Milik sendiri |
| Buat jurnal | ❌ | ✅ |
| Ubah jurnal | Kapan saja | Milik sendiri, maks. 24 jam |
| Hapus jurnal | ✅ | ❌ |

Pembatasan admin diterapkan lewat middleware `admin`, sehingga siswa tetap tidak bisa membuka halaman admin walaupun mengetik URL-nya langsung.

## Testing dan Code Style

```bash
php artisan test --compact
vendor/bin/pint
```

## Lisensi

Proyek ini dibuat di atas [Laravel](https://laravel.com) yang berlisensi [MIT](https://opensource.org/licenses/MIT).
