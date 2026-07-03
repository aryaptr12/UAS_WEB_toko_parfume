# Walkthrough: Fitur Login dan Logout Berhasil Ditambahkan

Kami telah mengimplementasikan sistem login dan logout yang aman dan premium untuk aplikasi **Laravel Parfum**. Panel admin sekarang sepenuhnya dilindungi dan hanya bisa diakses oleh admin terdaftar.

---

## Perubahan yang Dilakukan

### 1. Otentikasi & Sesi
- **[NEW] [AuthController.php](file:///c:/kuliah/pengembangan_layanan_web_parfum-main/app/Http/Controllers/AuthController.php)**: Menangani alur penayangan halaman login, proses autentikasi (dengan *session regeneration* untuk mencegah session fixation), dan proses logout (menghapus session & regenerasi CSRF token).

### 2. Antarmuka Halaman Login
- **[NEW] [login.blade.php](file:///c:/kuliah/pengembangan_layanan_web_parfum-main/resources/views/auth/login.blade.php)**: Mendesain halaman login kustom dengan latar belakang gelap (*dark mode*) dan aksen emas (*gold*) yang serasi dengan identitas visual toko. Dilengkapi dengan validasi pesan error yang interaktif.

### 3. Keamanan Rute (Routing)
- **[MODIFY] [web.php](file:///c:/kuliah/pengembangan_layanan_web_parfum-main/routes/web.php)**: 
  - Memproteksi rute `/admin` dengan middleware `auth`.
  - Menambahkan rute tamu (`guest`) untuk `/login` (akses form & submit).
  - Menambahkan rute `/logout` (POST) yang diamankan middleware `auth`.

### 4. Database User Administrator
- **[MODIFY] [DatabaseSeeder.php](file:///c:/kuliah/pengembangan_layanan_web_parfum-main/database/seeders/DatabaseSeeder.php)**: Membuat akun administrator default:
  - **Email**: `admin@parfum.com`
  - **Password**: `admin123`
- *Database telah berhasil di-seed ulang.*

### 5. Layout Toko & Admin Dinamis
- **[MODIFY] [store.blade.php](file:///c:/kuliah/pengembangan_layanan_web_parfum-main/resources/views/layouts/store.blade.php)**: 
  - Navbar atas sekarang dinamis: Menampilkan "Login" jika tamu, atau "Admin Panel" & "Logout" jika sudah masuk.
  - Ditambahkan toast notification premium melayang (*floating success banner*) untuk feedback saat logout berhasil.
- **[MODIFY] [admin.blade.php](file:///c:/kuliah/pengembangan_layanan_web_parfum-main/resources/views/layouts/admin.blade.php)**:
  - Mengganti teks statis "Admin" dengan nama asli dari database (`Auth::user()->name`) pada sidebar dan navbar.
  - Memasukkan tombol "Logout" (POST method) di dropdown profil Admin.

---

## Cara Verifikasi Secara Manual

> [!NOTE]
> Terjadi kendala inisialisasi browser internal di lingkungan otomatis ini (`CDP port resolution error`), sehingga Anda dapat melakukan uji coba langsung di browser lokal Anda dengan langkah berikut:

1. **Jalankan server lokal Anda**:
   ```bash
   php artisan serve
   ```
2. **Uji Proteksi Admin**:
   Buka `http://127.0.0.1:8000/admin`. Anda harus diarahkan secara otomatis ke halaman login kustom (`http://127.0.0.1:8000/login`).
3. **Uji Validasi Form**:
   Masukkan data sembarang / kosong lalu klik **Login**. Periksa apakah notifikasi error merah yang elegan muncul.
4. **Login Berhasil**:
   Masukkan kredensial berikut:
   - **Email**: `admin@parfum.com`
   - **Password**: `admin123`
   
   Anda akan berhasil masuk dan melihat Dashboard Admin dengan nama profil Anda **Admin Parfum**.
5. **Uji Navigasi & Logout**:
   - Di panel admin, klik profil di kanan atas, lalu klik **Logout**.
   - Atau buka halaman depan toko di `http://127.0.0.1:8000`, navbar akan menampilkan opsi **Admin Panel** & **Logout**. Klik **Logout**.
   - Pastikan Anda diarahkan kembali ke halaman utama dengan toast sukses di pojok kanan atas.
