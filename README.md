# Mpek-Mpek Bu Titin — Sistem Kasir & Stok

Tugas Besar Pengembangan Aplikasi Website (PAW) — Kelompok 6, S1 Sistem Informasi, Telkom University Jakarta.
Aplikasi web **Laravel + MySQL + Blade** untuk usaha pempek "Mpek-Mpek Bu Titin": kasir (POS), status pesanan,
stok siap jual, dashboard, dan laporan penjualan.

## Peran pengguna
| Peran | Akses |
|---|---|
| **Owner** (Ibu Titin) | Semua halaman: dashboard, master menu/kategori/pengguna, laporan |
| **Staf** (kasir) | Kasir (POS), antrean pesanan, stok harian |

## Akun demo (dibuat oleh seeder)
| Peran | Email | Password |
|---|---|---|
| Owner | `owner@bututin.test` | `password` |
| Staf | `kasir@bututin.test` | `password` |

## Cara menjalankan (pertama kali)
Prasyarat: **PHP 8.3+**, **Composer**, **MySQL** (disarankan Laragon atau XAMPP), **Git**.

1. Nyalakan MySQL, lalu buat database kosong bernama **`pempek_pos`** (lewat phpMyAdmin/HeidiSQL).
2. Jalankan di terminal:
   ```bash
   git clone <URL-REPO>
   cd TUGAS_BESAR_PAW_KELOMPOK6
   composer install
   cp .env.example .env          # Windows CMD: copy .env.example .env
   php artisan key:generate
   ```
3. Buka `.env`, pastikan `DB_USERNAME` dan `DB_PASSWORD` sesuai MySQL di laptop masing-masing
   (XAMPP/Laragon biasanya `root` dan kosong).
4. Buat tabel dan data awal, lalu jalankan:
   ```bash
   php artisan migrate:fresh --seed
   php artisan serve
   ```
5. Buka http://127.0.0.1:8000 lalu login dengan akun demo di atas.

> Setelah ada perubahan migration dari siapa pun, jalankan ulang `php artisan migrate:fresh --seed`
> (menghapus data lokal dan membuat ulang dari seeder).

### Masalah umum
- *Connection refused*: MySQL belum menyala atau port bukan 3306 (ubah `DB_PORT`).
- *Unknown database*: database `pempek_pos` belum dibuat (langkah 1).
- *Table sessions not found*: belum menjalankan `php artisan migrate:fresh --seed`.
- *could not find driver*: aktifkan ekstensi `pdo_mysql` di `php.ini`.
- *403 Anda tidak memiliki hak akses*: akun yang login bukan Owner. Logout, lalu login sebagai Owner.

## Pembagian fitur (10 fitur wajib)
| Anggota | Fitur |
|---|---|
| Aniq | #1 Login & sesi, #2 Dua peran |
| Meli | #3 CRUD data master, #8 Validasi |
| Iman | #4 Alur transaksi + status, #5 Perhitungan otomatis |
| Haikal | #6 Laporan + export CSV/PDF, #7 Cari/filter/urut |
| Ken | #9 Dashboard, #10 Tampilan responsif |

## Alur kerja Git
1. `git checkout main && git pull` (ambil versi terbaru).
2. `git checkout -b fitur/nama-fitur` (buat branch sendiri, jangan kerja di `main`).
3. Ngoding, lalu `git add .` → `git commit -m "pesan jelas"` → `git push -u origin fitur/nama-fitur`.
4. Buat **Pull Request** di GitHub ke `main`; setelah dicek, di-merge.
5. Di `routes/web.php` hanya ubah baris route fitur sendiri.
6. **Jangan commit file `.env`.**

## Struktur penting
```
app/Models/                 Model Eloquent (User, Category, Menu, Order, OrderItem, StockLog)
app/Services/OrderService   Logika transaksi: total, potong stok, kembalian, status
app/Http/Middleware/        RoleMiddleware (owner / staf)
app/Http/Controllers/       Controller tiap fitur
database/migrations/        Skema database
database/seeders/           Akun demo, kategori, menu
resources/views/            Tampilan Blade (layouts, partials, owner, staf, auth)
public/css/app.css          Gaya tampilan (palet warna diatur di :root)
routes/web.php              Daftar route
docs/                       ERD dan wireframe
```
