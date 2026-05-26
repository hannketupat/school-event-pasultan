# ✅ Verification Checklist - Register & Login Implementation

## Pre-Launch Verification

### 1. Database & Migrations
- [ ] MySQL server berjalan (check Laragon)
- [ ] Database `school_event_db` sudah dibuat
- [ ] Jalankan: `php artisan migrate --force`
- [ ] Jalankan: `php artisan db:seed`
- [ ] Verifikasi tabel `users` sudah ada di database
- [ ] Verifikasi tabel `sessions` sudah ada di database
- [ ] Verifikasi 2 test users sudah ada:
  - [ ] `admin@example.com` dengan password `password123`
  - [ ] `test@example.com` dengan password `password123`

### 2. Files & Structure
- [ ] `app/Http/Middleware/Authenticate.php` sudah dibuat
- [ ] `database/seeders/UserSeeder.php` sudah dibuat
- [ ] `bootstrap/app.php` sudah ter-update dengan middleware alias
- [ ] `routes/web.php` sudah ter-update dengan middleware groups
- [ ] Semua view files sudah ter-update dengan bahasa Indonesia

### 3. Dependencies
- [ ] Composer packages sudah ter-install: `composer install`
- [ ] NPM packages sudah ter-install: `npm install`
- [ ] Laravel UI package sudah ter-install: `composer require laravel/ui`

### 4. Assets Compilation
- [ ] Jalankan: `npm run dev` (untuk development)
- [ ] Atau jalankan: `npm run build` (untuk production)
- [ ] Verifikasi CSS dan JS assets ter-compile dengan benar

---

## Runtime Verification

### 5. Server Startup
- [ ] Terminal 1: `php artisan serve`
  - Expected output: "Server running on http://127.0.0.1:8000"
- [ ] Terminal 2: `npm run dev` (in another terminal)
  - Expected output: "VITE v*.*.* ready in #### ms"
- [ ] Buka browser: `http://localhost:8000`
- [ ] Verifikasi halaman welcome terbuka tanpa error

---

## Functionality Verification

### 6. Guest Navigation (Unauthenticated User)
- [ ] Navbar menampilkan: **"Login"** button
- [ ] Navbar menampilkan: **"Register"** button
- [ ] Navbar **TIDAK** menampilkan dropdown menu user
- [ ] Home link ada di navbar
- [ ] Dashboard link **TIDAK** ada di navbar (hanya untuk authenticated users)

### 7. Login Page
- [ ] Klik tombol "Login" di navbar
- [ ] Form login muncul dengan benar
- [ ] Form memiliki fields: Email dan Password
- [ ] Form memiliki checkbox: "Ingat Saya"
- [ ] Form memiliki buttons: "Login" dan "Lupa Password?"
- [ ] Ada link ke halaman Register
- [ ] Verifikasi styling sesuai dengan design (bootstrap cards)

### 8. Login Functionality
- [ ] Login dengan: `admin@example.com` / `password123`
- [ ] **SUCCESS**: Redirect ke `/home` (dashboard)
- [ ] **FAILURE**: Error message muncul jika email/password salah
- [ ] Password field **tidak menampilkan** password saat diketik

### 9. Authenticated Navigation (After Login)
- [ ] Navbar menampilkan: **"Halo, Admin User"** (nama dari akun)
- [ ] Navbar **TIDAK** menampilkan tombol Login/Register
- [ ] Home link tetap ada
- [ ] Dashboard link sekarang **MUNCUL** di navbar
- [ ] Klik "Dashboard" link → redirect ke `/dashboard`
- [ ] Dropdown menu ada saat hover pada "Halo, Admin User"

### 10. Logout Functionality - CRITICAL SECURITY TEST
- [ ] Klik pada "Halo, Admin User" untuk buka dropdown
- [ ] Dropdown menu menampilkan: **"Keluar"** button
- [ ] Klik "Keluar"
- [ ] **VERIFY**: Request menggunakan **POST method** (bukan GET)
  - Method: Buka browser dev tools (F12) → Network tab
  - Klik Logout
  - Verifikasi request method adalah "POST"
- [ ] **VERIFY**: Page menggunakan form submission (bukan simple redirect)
  - Inspect element "Keluar" link
  - Verifikasi ada form dengan id="logout-form"
  - Verifikasi form method="POST"
  - Verifikasi form action="{{ route('logout') }}"
- [ ] Redirect ke halaman login
- [ ] Session clear (navbar kembali menampilkan Login/Register)

### 11. Protected Routes - Guest Access (CRITICAL)
1. **Logout terlebih dahulu** untuk memastikan guest mode
2. **Test Case: `/dashboard`**
   - [ ] Buka URL: `http://localhost:8000/dashboard`
   - [ ] **EXPECTED**: Automatic redirect ke login page
   - [ ] **VERIFY**: URL di address bar berubah ke `/login`
3. **Test Case: `/events`**
   - [ ] Buka URL: `http://localhost:8000/events`
   - [ ] **EXPECTED**: Automatic redirect ke login page
4. **Test Case: `/event/create`**
   - [ ] Buka URL: `http://localhost:8000/event/create`
   - [ ] **EXPECTED**: Automatic redirect ke login page
5. **Test Case: `/dashboard/category/create`**
   - [ ] Buka URL: `http://localhost:8000/dashboard/category/create`
   - [ ] **EXPECTED**: Automatic redirect ke login page

### 12. Protected Routes - Authenticated Access
1. **Login terlebih dahulu** dengan akun test
2. **Test Case: `/dashboard`**
   - [ ] Buka URL: `http://localhost:8000/dashboard`
   - [ ] **EXPECTED**: Dashboard page ditampilkan dengan welcome message
   - [ ] Verifikasi welcome message: "Selamat Datang, Admin User!"
   - [ ] Verifikasi ada 2 card: "Kelola Kategori" dan "Kelola Acara"
3. **Test Case: `/events`**
   - [ ] Klik "Kelola Acara" di dashboard
   - [ ] **EXPECTED**: Events list page ditampilkan
4. **Test Case: Category Management**
   - [ ] Klik "Kelola Kategori" di dashboard
   - [ ] **EXPECTED**: Categories list page ditampilkan

### 13. Register Functionality
1. **Logout terlebih dahulu**
2. **Test Case: Register Page**
   - [ ] Klik tombol "Register" di navbar
   - [ ] Form register muncul dengan benar
   - [ ] Form memiliki fields:
     - [ ] Nama Lengkap
     - [ ] Email
     - [ ] Password
     - [ ] Konfirmasi Password
3. **Test Case: Register New User**
   - [ ] Isi form dengan:
     - Nama: "John Doe"
     - Email: "john@example.com"
     - Password: "password123"
     - Konfirmasi: "password123"
   - [ ] Klik "Daftar"
   - [ ] **EXPECTED**: Redirect ke login page
   - [ ] **EXPECTED**: Success message (jika ada)
4. **Test Case: Login dengan Akun Baru**
   - [ ] Login dengan: `john@example.com` / `password123`
   - [ ] **EXPECTED**: Berhasil login dan redirect ke `/home`
   - [ ] **EXPECTED**: Navbar menampilkan "Halo, John Doe"

### 14. Register Validation
1. **Test Case: Email Already Exists**
   - [ ] Coba register dengan email yang sudah ada: `admin@example.com`
   - [ ] **EXPECTED**: Error message "Email already exists" atau sejenis
2. **Test Case: Password Mismatch**
   - [ ] Coba register dengan password yang tidak cocok di confirm field
   - [ ] **EXPECTED**: Error message tentang password mismatch
3. **Test Case: Invalid Email**
   - [ ] Coba register dengan email invalid: "notanemail"
   - [ ] **EXPECTED**: Error message "Email must be valid"

### 15. CSRF Protection
1. **Inspect Login Form**
   - [ ] Buka halaman login
   - [ ] Inspect element form (F12 → Elements)
   - [ ] Verifikasi ada hidden input: `name="_token"`
   - [ ] Verifikasi ada value yang di-generate
2. **Inspect Register Form**
   - [ ] Buka halaman register
   - [ ] Inspect element form
   - [ ] Verifikasi ada hidden input: `name="_token"`
3. **Inspect Logout Form**
   - [ ] Login ke aplikasi
   - [ ] Inspect element "Keluar" link
   - [ ] Verifikasi ada form hidden dengan:
     - [ ] `id="logout-form"`
     - [ ] `method="POST"`
     - [ ] Hidden input: `name="_token"`

### 16. Welcome/Home Page
- [ ] Buka `http://localhost:8000/`
- [ ] **As Guest**:
  - [ ] Hero section muncul dengan benar
  - [ ] Event cards ditampilkan
  - [ ] Navbar menampilkan Login/Register
- [ ] **As Authenticated User**:
  - [ ] Hero section muncul dengan benar
  - [ ] Event cards ditampilkan
  - [ ] Navbar menampilkan username dan Dashboard link

### 17. Error Handling
- [ ] **Invalid email format**: Try login dengan invalid email
- [ ] **Non-existent account**: Try login dengan email yang tidak ada
- [ ] **Wrong password**: Try login dengan password yang salah
- [ ] **Expired session**: Stay inactive > 2 hours, then try access protected route
  - [ ] **EXPECTED**: Redirect to login

### 18. Session Management
- [ ] Login dengan akun test
- [ ] Buka developer tools (F12)
- [ ] Check Application/Cookies tab
- [ ] Verifikasi ada cookie: `LARAVEL_SESSION`
- [ ] Close browser dan buka kembali
- [ ] **EXPECTED**: Tetap login (session persisted)
- [ ] Clear cookies, refresh page
- [ ] **EXPECTED**: Redirect to login

### 19. Remember Me Feature
- [ ] Buka login page
- [ ] Check checkbox "Ingat Saya"
- [ ] Login dengan akun test
- [ ] Check browser cookies (F12)
- [ ] Verifikasi ada cookie: `remember_*` untuk persistent login
- [ ] Close browser completely
- [ ] Buka aplikasi kembali
- [ ] **EXPECTED**: Tetap login (remember token working)

### 20. Responsive Design (Mobile)
- [ ] Open browser dev tools (F12)
- [ ] Toggle device toolbar (mobile view)
- [ ] Navbar hamburger menu muncul
- [ ] Click hamburger menu
- [ ] Verifikasi navbar items muncul di mobile menu
- [ ] Test di berbagai ukuran screen:
  - [ ] Mobile (320px)
  - [ ] Tablet (768px)
  - [ ] Desktop (1024px+)

---

## Security Verification

### 21. Authentication & Authorization
- [ ] ✅ Logout menggunakan POST (already verified in #10)
- [ ] ✅ Guest redirected otomatis ke login (already verified in #11)
- [ ] ✅ Protected routes hanya accessible oleh authenticated users (verified in #12)
- [ ] ✅ CSRF tokens di semua forms (verified in #15)

### 22. Password Security
- [ ] ✅ Passwords tidak disimpan plain text (menggunakan bcrypt)
- [ ] ✅ Password field menggunakan type="password"
- [ ] ✅ Password tidak di-echo ke user saat login

### 23. Session Security
- [ ] Sessions disimpan di database (verified in #6)
- [ ] Session cookies hanya diset setelah successful login
- [ ] Session destroyed saat logout

---

## Performance Verification

### 24. Page Load Time
- [ ] Welcome page load time < 1 second (without assets)
- [ ] Login page load time < 1 second
- [ ] Dashboard page load time < 1 second
- [ ] Assets (CSS/JS) ter-load dengan cepat

### 25. Database Queries
- [ ] Jalankan dengan Laravel Debug Bar (jika terinstall)
- [ ] Verifikasi tidak ada N+1 queries
- [ ] Verifikasi queries optimal

---

## Final Sign-Off

### 26. Production Readiness
- [ ] ✅ All tests passed
- [ ] ✅ No console errors
- [ ] ✅ No database errors
- [ ] ✅ All files committed to git
- [ ] ✅ Documentation updated
- [ ] ✅ Ready for deployment

---

## Test Results Summary

**Date Tested**: _______________  
**Tested By**: _______________  
**Status**: _______________

### Test Results
- Total Test Cases: 26 sections with 100+ individual checks
- Passed: _____ / 100+
- Failed: _____ / 100+
- Blocked: _____ / 100+

### Issues Found
```
1. _________________________________
2. _________________________________
3. _________________________________
```

### Notes
```
_________________________________________________
_________________________________________________
_________________________________________________
```

---

**Generated**: 22 May 2026  
**Version**: 1.0  
**Status**: Ready for QA Testing
