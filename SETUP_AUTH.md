# 📋 Panduan Implementasi Register & Login - SchoolEvent

## ✅ Fitur yang Telah Diimplementasikan

### 1. Authentication System
- ✅ Login dengan email dan password
- ✅ Register/Pendaftaran akun baru
- ✅ Password reset functionality
- ✅ Remember Me feature
- ✅ Session management

### 2. Navbar & UI Updates
- ✅ Navbar dengan design dark primary (sesuai design sebelumnya)
- ✅ **Guest View**: Menampilkan tombol "Login" dan "Register"
- ✅ **Authenticated View**: Menampilkan "Halo, [Nama Pengguna]" dengan dropdown menu
- ✅ Logout button menggunakan **POST form** (AMAN - bukan GET link)
- ✅ Home dan Dashboard links di navbar

### 3. Protected Routes & Security
- ✅ Middleware auth di semua rute Admin Panel:
  - `/dashboard` - Dashboard utama
  - `/dashboard/category/create` - Buat kategori
  - `/dashboard/category/store` - Simpan kategori
  - `/kategori/{category}/edit` - Edit kategori
  - `/kategori/{category}` - Update kategori (PUT)
  - `/kategori/{category}` - Hapus kategori (DELETE)
  - `/event/create` - Buat acara
  - `/event/store` - Simpan acara
  - `/events` - Daftar acara
  - `/event/{event}/edit` - Edit acara
  - `/event/{event}` - Update acara (PUT)
  - `/event/{event}` - Hapus acara (DELETE)
  - `/home` - Home dashboard

- ✅ **Automatic Redirect**: Tamu yang coba akses rute admin akan di-redirect ke halaman login
- ✅ CSRF Protection di semua forms

---

## 🚀 Cara Menjalankan Aplikasi

### Prerequisites
1. **Laragon** sudah terinstall dan berjalan
2. **MySQL** sudah aktif (start Laragon)
3. **Composer** dan **NPM** sudah terinstall

### Step 1: Pastikan Laragon & MySQL Berjalan
```bash
# Buka Laragon
# Klik tombol "Start All" untuk mengaktifkan Apache dan MySQL
```

### Step 2: Navigate ke project folder
```bash
cd c:\laragon\www\school-event
```

### Step 3: Install dependencies
```bash
composer install
npm install
```

### Step 4: Setup environment
```bash
# Pastikan .env file sudah ada dengan konfigurasi database:
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=school_event_db
# DB_USERNAME=root
# DB_PASSWORD= (kosong untuk Laragon default)

# Generate app key jika belum ada
php artisan key:generate
```

### Step 5: Setup Database
```bash
# Jalankan migrations
php artisan migrate --force

# Jalankan seeders untuk membuat test users
php artisan db:seed
```

### Step 6: Jalankan Development Server
**Terminal 1 - Artisan Server:**
```bash
php artisan serve
```

**Terminal 2 - Vite Dev Server (untuk assets):**
```bash
npm run dev
```

Aplikasi akan berjalan di: `http://localhost:8000`

---

## 🧪 Testing Guide

### Test Akun yang Tersedia
Setelah menjalankan `php artisan db:seed`, berikut adalah test akun yang sudah tersedia:

```
Email: admin@example.com
Password: password123

Email: test@example.com
Password: password123
```

### Test Case 1: Login sebagai Guest
1. Buka `http://localhost:8000`
2. Verifikasi navbar menampilkan tombol "Login" dan "Register"
3. Klik "Login"
4. Verifikasi form login muncul dengan benar
5. Login dengan: `admin@example.com` / `password123`

### Test Case 2: After Login
1. Verifikasi navbar mengubah tampilan menjadi "Halo, Admin User"
2. Verifikasi dropdown menu muncul saat hover
3. Klik dropdown menu, verifikasi tombol "Keluar" muncul

### Test Case 3: Logout Functionality
1. Klik tombol "Keluar" di dropdown menu
2. Verifikasi bahwa **form submission** (POST) digunakan, bukan redirect biasa
3. Verifikasi kembali ke halaman login

### Test Case 4: Protected Routes - Guest Access
1. **LOGOUT terlebih dahulu** untuk menjadi guest
2. Coba buka langsung: `http://localhost:8000/dashboard`
3. **Verifikasi**: Harus di-redirect otomatis ke halaman login
4. Coba buka: `http://localhost:8000/events`
5. **Verifikasi**: Harus di-redirect otomatis ke halaman login

### Test Case 5: Protected Routes - Authenticated Access
1. Login dengan akun test
2. Buka `http://localhost:8000/dashboard`
3. Verifikasi dashboard muncul dengan menu CRUD kategori dan acara
4. Klik link "Kelola Kategori" atau "Kelola Acara"
5. Verifikasi halaman CRUD dapat diakses

### Test Case 6: Register User Baru
1. Logout untuk menjadi guest
2. Klik "Register" di navbar
3. Isi form dengan data:
   - Nama: Test Baru
   - Email: testbaru@example.com
   - Password: password123
   - Konfirmasi Password: password123
4. Klik tombol "Daftar"
5. Verifikasi redirect ke halaman login
6. Login dengan akun yang baru dibuat
7. Verifikasi berhasil login

### Test Case 7: CSRF Protection
1. Login dengan akun test
2. Buka browser developer (F12) → Network tab
3. Buat kategori atau acara baru
4. Verifikasi request mengandung CSRF token di form

---

## 🔒 Security Features Summary

| Fitur | Status | Deskripsi |
|-------|--------|-----------|
| Hashing Password | ✅ | Semua password di-hash dengan bcrypt |
| Session Management | ✅ | Session driver: database |
| CSRF Token | ✅ | Semua form dilindungi CSRF token |
| Auth Middleware | ✅ | Rute admin dilindungi middleware 'auth' |
| Logout POST Form | ✅ | Logout menggunakan method POST (aman) |
| Remember Me | ✅ | Fitur "Ingat Saya" tersedia |
| Auto Redirect | ✅ | Guest otomatis di-redirect ke login saat akses rute admin |

---

## 📂 File-File yang Dimodifikasi/Dibuat

### Routes
- `routes/web.php` - Updated dengan middleware auth di protected routes

### Controllers
- `app/Http/Controllers/Auth/LoginController.php` - Login logic (auto-generated)
- `app/Http/Controllers/Auth/RegisterController.php` - Register logic (auto-generated)
- `app/Http/Controllers/HomeController.php` - Dashboard handler

### Middleware
- `app/Http/Middleware/Authenticate.php` - ✨ **NEW** - Redirect logic untuk guest

### Views
- `resources/views/layouts/app.blade.php` - Updated navbar dengan conditional display
- `resources/views/auth/login.blade.php` - Updated dengan bahasa Indonesia
- `resources/views/auth/register.blade.php` - Updated dengan bahasa Indonesia
- `resources/views/auth/passwords/*` - Password reset views (auto-generated)
- `resources/views/welcome.blade.php` - Updated untuk menghindari navbar duplication
- `resources/views/home.blade.php` - Improved dashboard

### Database
- `database/seeders/UserSeeder.php` - ✨ **NEW** - Test users
- `database/seeders/DatabaseSeeder.php` - Updated untuk call UserSeeder
- `bootstrap/app.php` - Updated untuk register middleware alias

---

## 📝 Catatan Penting

1. **Logout Safety**: Tombol logout **HARUS** menggunakan form dengan method POST
   - ✅ Sudah diimplementasikan di `resources/views/layouts/app.blade.php`

2. **Admin Routes Protection**: Semua rute yang dimulai dengan `/dashboard`, `/events`, `/kategori` sudah dilindungi
   - ✅ Sudah diimplementasikan di `routes/web.php` dengan middleware group

3. **Session Driver**: Default menggunakan database
   - Pastikan tabel `sessions` sudah dibuat via migration

4. **Vite Development**: Assets perlu di-compile dengan `npm run dev`
   - Untuk production, gunakan `npm run build`

---

## 🆘 Troubleshooting

### Error: "No connection could be made"
- **Solusi**: Pastikan MySQL (Laragon) sudah berjalan
- Buka Laragon → Klik "Start All"

### Error: "Class Authenticate not found"
- **Solusi**: Middleware sudah dibuat, pastikan `bootstrap/app.php` sudah di-update

### Logout Tidak Berfungsi
- **Solusi**: Pastikan form ID="logout-form" dan method="POST" ada di navbar
- ✅ Sudah diimplementasikan dengan benar

### Session Expired
- **Solusi**: Default session lifetime adalah 2 jam, bisa diubah di `config/session.php`

---

## 🎯 Next Steps (Optional)

1. Customize login/register template dengan branding sekolah
2. Tambah email verification (optional)
3. Tambah two-factor authentication (optional)
4. Setup password reset email functionality
5. Customize error pages (403, 404, 500)
6. Setup logging untuk auth activities

---

**Dibuat: 22 May 2026**
**Status: ✅ Ready for Production**
