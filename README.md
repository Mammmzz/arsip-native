# E-arsip OSSMEKGATA 25

**Sistem Arsip Digital OSIS SMK Negeri 3 Tuban**

Aplikasi web untuk mengelola surat masuk dan surat keluar dengan fitur lengkap seperti CRUD, laporan, dan export PDF.

---

## 📋 Fitur

### 🔐 Authentication & Authorization
- Login & Register dengan validasi
- Role-based access (Admin & User)
- Session management
- Password hashing (bcrypt)
- CSRF protection

### 📊 Dashboard
- Statistik surat masuk & keluar
- Grafik bar (6 bulan terakhir) dari database real
- Grafik pie distribusi surat
- Tabel surat terbaru

### ✉️ Surat Masuk
- Create, Read, Update, Delete
- Upload file lampiran (PDF, DOC, DOCX)
- Filter & search dengan DataTables
- Format tanggal: Tanggal Bulan Tahun (Indonesia)

### 📤 Surat Keluar
- Create, Read, Update, Delete
- Upload file lampiran (PDF, DOC, DOCX)
- Filter & search dengan DataTables
- Format tanggal: Tanggal Bulan Tahun (Indonesia)

### 👥 User Management (Admin Only)
- CRUD users
- Assign roles (Admin/User)
- User hanya bisa akses data sendiri

### 📑 Laporan
- Filter berdasarkan jenis surat (Semua/Masuk/Keluar)
- Filter berdasarkan periode tanggal
- Export PDF dengan TCPDF
- Tampilan table elegant

### 🎨 UI/UX
- Sidebar gahar dengan gradient blue
- Footer elegant dengan wave animation & floating particles
- Toast notification untuk feedback
- Responsive design (mobile-friendly)
- Password toggle (show/hide)
- Elegant forms & tables

---

## 🛠️ Tech Stack

- **Backend**: PHP Native (tanpa framework)
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **JavaScript**: jQuery, Chart.js, DataTables
- **PDF**: TCPDF
- **Icons**: Bootstrap Icons
- **Server**: Apache (XAMPP/LAMPP)

---

## 📦 Instalasi

### A. Instalasi di Linux (LAMPP/XAMPP)

#### 1. Clone Repository
```bash
cd /opt/lampp/htdocs/
git clone https://github.com/Mammmzz/arsip-native.git
```

#### 2. Import Database
```bash
# Buka phpMyAdmin atau gunakan command line
mysql -u root -p
```

Kemudian jalankan:
```sql
CREATE DATABASE arsip_native;
USE arsip_native;
SOURCE /opt/lampp/htdocs/arsip-native/database/arsip_native.sql;
```

**Atau via phpMyAdmin:**
1. Buka http://localhost/phpmyadmin
2. Buat database baru: `arsip_native`
3. Import file `database/arsip_native.sql`

#### 3. Konfigurasi Database
Edit file `config/database.php` jika perlu (default sudah sesuai):
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'arsip_native');
```

#### 4. Set Permission untuk Upload Directory
```bash
chmod -R 777 /opt/lampp/htdocs/arsip-native/uploads/
```

#### 5. Akses Aplikasi
Buka browser dan akses:
```
http://localhost/arsip-native/
```

#### 6. Login
**Admin:**
- Username: `admin`
- Password: `admin123`

**User:**
- Username: `user`
- Password: `user123`

---

### B. Instalasi di Windows (XAMPP)

#### 1. Download & Install XAMPP
1. Download XAMPP dari: https://www.apachefriends.org/
2. Install XAMPP ke `C:\xampp\`
3. Jalankan **XAMPP Control Panel**
4. Start **Apache** dan **MySQL**

#### 2. Clone atau Extract Project
**Cara 1: Menggunakan Git**
```bash
# Buka Command Prompt atau Git Bash
cd C:\xampp\htdocs\
git clone https://github.com/Mammmzz/arsip-native.git
```

**Cara 2: Download ZIP**
1. Download project sebagai ZIP dari GitHub
2. Extract ke folder `C:\xampp\htdocs\arsip-native\`

#### 3. Import Database
**Via phpMyAdmin:**
1. Buka browser dan akses: `http://localhost/phpmyadmin`
2. Klik **"New"** untuk membuat database baru
3. Nama database: `arsip_native`
4. Collation: `utf8mb4_general_ci`
5. Klik **"Create"**
6. Pilih database `arsip_native` yang baru dibuat
7. Klik tab **"Import"**
8. Klik **"Choose File"** dan pilih file:
   ```
   C:\xampp\htdocs\arsip-native\database\arsip_native.sql
   ```
9. Scroll ke bawah dan klik **"Go"**
10. Tunggu sampai muncul pesan sukses

**Via MySQL Command Line (Optional):**
```bash
# Buka Command Prompt
cd C:\xampp\mysql\bin\
mysql.exe -u root -p
```

Kemudian jalankan:
```sql
CREATE DATABASE arsip_native;
USE arsip_native;
SOURCE C:/xampp/htdocs/arsip-native/database/arsip_native.sql;
EXIT;
```

#### 4. Konfigurasi (Opsional)
File konfigurasi sudah sesuai dengan setting default XAMPP. Jika perlu ubah, edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Kosongkan jika tidak ada password
define('DB_NAME', 'arsip_native');
```

#### 5. Set Permission Upload Folder
Pastikan folder `uploads/` bisa ditulis:
1. Klik kanan folder `C:\xampp\htdocs\arsip-native\uploads\`
2. Properties → Security → Edit
3. Pilih user Anda dan beri **Full Control**
4. Klik Apply → OK

#### 6. Akses Aplikasi
Buka browser (Chrome/Firefox/Edge) dan akses:
```
http://localhost/arsip-native/
```

Atau jika menggunakan port lain:
```
http://localhost:8080/arsip-native/
```

#### 7. Login
**Admin:**
- Username: `admin`
- Password: `admin123`

**User:**
- Username: `user`
- Password: `user123`

---

## 🚀 Cara Menggunakan

### Login
1. Buka `http://localhost/arsip-native/`
2. Masukkan username dan password
3. Klik tombol **Login**

### Dashboard
- Lihat statistik dan grafik
- Grafik menampilkan data 6 bulan terakhir
- Scroll ke bawah untuk lihat surat terbaru

### Surat Masuk
1. Klik menu **"Surat Masuk"**
2. Klik tombol **"+ Tambah Surat Masuk"**
3. Isi form:
   - No. Surat
   - Tanggal Surat
   - Pengirim
   - Perihal
   - File Lampiran (opsional)
4. Klik **"Simpan"**

### Surat Keluar
1. Klik menu **"Surat Keluar"**
2. Klik tombol **"+ Tambah Surat Keluar"**
3. Isi form dengan data yang diminta
4. Klik **"Simpan"**

### Laporan
1. Klik menu **"Laporan"**
2. Pilih:
   - Jenis Surat (Semua/Masuk/Keluar)
   - Tanggal Mulai
   - Tanggal Selesai
3. Klik **"Tampilkan"**
4. Klik **"Export PDF"** untuk download laporan

### User Management (Admin Only)
1. Klik menu **"Manajemen User"**
2. Klik **"+ Tambah User"**
3. Isi data user baru
4. Pilih role (Admin/User)
5. Klik **"Simpan"**

---

## 📁 Struktur Folder

```
arsip-native/
├── assets/
│   ├── css/
│   ├── js/
│   │   └── toast.js
│   └── images/
│       ├── logo.png
│       └── osis.png
├── config/
│   ├── config.php
│   └── database.php
├── database/
│   └── arsip_native.sql
├── includes/
│   ├── auth.php
│   ├── db.php
│   ├── footer-content.php
│   ├── functions.php
│   ├── init.php
│   └── security.php
├── layouts/
│   ├── header-admin.php
│   ├── header-user.php
│   ├── footer-admin.php
│   └── footer-user.php
├── pages/
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── surat-masuk/
│   │   ├── surat-keluar/
│   │   ├── users/
│   │   └── laporan/
│   ├── user/
│   │   ├── dashboard.php
│   │   ├── surat-masuk/
│   │   ├── surat-keluar/
│   │   └── laporan/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── uploads/
├── vendor/
│   └── tcpdf/
├── .gitignore
├── index.php
└── README.md
```

---

## 🔧 Troubleshooting

### 1. Error "Access Denied" saat Login
- Pastikan database sudah diimport dengan benar
- Cek koneksi database di `config/database.php`
- Pastikan MySQL/MariaDB sudah running

### 2. Upload File Gagal
- Cek permission folder `uploads/`
- Linux: `chmod -R 777 uploads/`
- Windows: Set Full Control di Security Properties

### 3. Halaman Blank/Error 500
- Cek file `config/database.php`
- Pastikan semua file ada dan lengkap
- Cek error log Apache di `xampp/logs/error_log`

### 4. TCPDF Error saat Export PDF
- Pastikan folder `vendor/tcpdf/` ada dan lengkap
- Jika tidak ada, download TCPDF dari: https://github.com/tecnickcom/TCPDF

### 5. Grafik Tidak Muncul
- Pastikan Chart.js sudah terload (cek koneksi internet)
- Clear browser cache (Ctrl + Shift + Delete)

### 6. XAMPP Apache tidak bisa start (Windows)
- Port 80 bentrok dengan Skype/IIS
- Ubah port Apache di `xampp/apache/conf/httpd.conf`
- Cari `Listen 80` ubah jadi `Listen 8080`
- Restart Apache

---

## 🎓 Default Users

| Role  | Username | Password   | Akses                              |
|-------|----------|------------|------------------------------------|
| Admin | admin    | admin123   | Full access (semua menu & data)    |
| User  | user     | user123    | Terbatas (hanya data sendiri)      |

**⚠️ PENTING:** Ubah password default setelah instalasi pertama!

---

## 📝 License

Project ini dibuat untuk keperluan **OSIS SMK Negeri 3 Tuban**.

---

## 👨‍💻 Developer

Dibuat dengan ❤️ untuk **OSSMEKGATA 25**

**E-arsip OSSMEKGATA 25** - Sistem Arsip Digital OSIS SMK Negeri 3 Tuban

---

## 🆘 Support

Jika ada pertanyaan atau masalah:
1. Buka **Issues** di GitHub repository
2. Atau hubungi developer melalui contact yang tersedia

---

## 🎉 Selamat Menggunakan!

Terima kasih telah menggunakan **E-arsip OSSMEKGATA 25**! 🚀

