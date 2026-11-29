# PetCare - Reservasi Pet Hotel & Grooming Hewan

## Fitur Utama

- Autentikasi manual (login, registrasi, logout) dengan kolom `role` (`admin` / `user`)
- `RoleMiddleware` (`role:admin`, `role:user`) memisahkan route dan halaman
- Ownership check: user tidak bisa melihat/mengubah/membatalkan booking milik user lain (HTTP 403)
- Kalkulasi otomatis di backend (`days`, `total_price`), bukan input user
- Validasi kapasitas harian dan tanggal, `DB::transaction()` pada create/edit/cancel booking dan proses admin
- Upload gambar layanan dan kartu vaksin ke `Storage::disk('public')`, file lama otomatis dihapus saat diganti
- Pencarian, filter, dan `paginate()->withQueryString()` di semua halaman daftar
- Dashboard statistik dinamis per role (agregasi Eloquent `count()` / `sum()`)

## Skema Relasi Tabel

```
users (id, name, email, phone, role, password, ...)
  |-- hasMany --> bookings

pet_categories (id, name)
  |-- hasMany --> services

services (id, pet_category_id FK, name, type[hotel|grooming], price, daily_capacity, description, image, is_active)
  |-- belongsTo --> pet_categories
  |-- hasMany   --> bookings

bookings (id, user_id FK, service_id FK, pet_name, start_date, end_date, days, total_price,
          status[pending|approved|rejected|completed|cancelled], vaccine_card, condition_notes, admin_notes)
  |-- belongsTo --> users, services
  |-- hasMany   --> booking_logs

booking_logs (id, booking_id FK, changed_by FK users, status, note)   <- riwayat perubahan status
```

| Relasi Eloquent                                                                     | Keterangan                               |
| ----------------------------------------------------------------------------------- | ---------------------------------------- |
| `User hasMany Booking`                                                              | satu user punya banyak booking           |
| `PetCategory hasMany Service`                                                       | satu kategori hewan punya banyak layanan |
| `Service belongsTo PetCategory`, `Service hasMany Booking`                          |                                          |
| `Booking belongsTo User`, `Booking belongsTo Service`, `Booking hasMany BookingLog` |                                          |

## Aturan Bisnis

- **Hotel**: `days = check_out - check_in` (check-out harus setelah check-in), `total = days x tarif harian`.
  Kandang terpakai pada malam `check_in` sampai sebelum `check_out` (hari check-out tidak dihitung).
- **Grooming**: `days = 1`, `total = harga paket`. Hanya memilih satu tanggal.
- **Kapasitas harian**: untuk setiap hari dalam rentang, jumlah booking aktif (`pending` + `approved`) pada layanan yang sama
  tidak boleh melebihi `daily_capacity`. Dicek saat user membuat/mengedit booking dan saat admin menyetujui.
- **User** boleh mengedit/membatalkan booking hanya selama status `pending`.
- **Admin**: `pending -> approved | rejected`, `approved -> completed | rejected`. Menolak wajib memakai catatan admin.
  Catatan kondisi hewan dapat diperbarui selama masa layanan (status `approved`).

## Instalasi

Prasyarat: PHP 8.2+, Composer, MySQL/MariaDB (atau SQLite).

Folder ini berisi file aplikasi saja (overlay). Buat project Laravel baru, lalu salin isi folder ini ke dalamnya
dan **timpa** file yang sama:

```bash
composer create-project laravel/laravel petcare
# salin isi folder ini ke dalam folder petcare/ (timpa file yang sudah ada)
cd petcare
cp .env.example .env
php artisan key:generate
```

Edit `.env` untuk koneksi database (contoh MySQL):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petcaree
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```bash
composer install
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000

> Jika sudah pernah `php artisan migrate`, gunakan `php artisan migrate:fresh --seed` karena
> migration `users` bawaan Laravel ditimpa (ditambah kolom `role` dan `phone`).

File bawaan yang ditimpa: `bootstrap/app.php` (alias middleware `role`), `routes/web.php`,
`app/Providers/AppServiceProvider.php` (pagination Bootstrap 5), `app/Models/User.php`,
`database/seeders/DatabaseSeeder.php`, dan migration `0001_01_01_000000_create_users_table.php`.

## Akun Demo (password semua: `password`)

| Role  | Email           |
| ----- | --------------- |
| Admin | admin@gmail.com |
| User  | baik@gmail.com  |
| User  | jeni@gmail.com  |

## Struktur Kode

```
app/Http/Middleware/RoleMiddleware.php
app/Http/Controllers/AuthController.php, ProfileController.php
app/Http/Controllers/Admin/{Dashboard,Category,Service,Booking}Controller.php
app/Http/Controllers/User/{Dashboard,Service,Booking}Controller.php
app/Models/{User,PetCategory,Service,Booking,BookingLog}.php
database/migrations/*, database/seeders/DatabaseSeeder.php
resources/views/{layouts,auth,profile,admin,user}/...
routes/web.php
```
