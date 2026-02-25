# 📦 Sistem Informasi Pengajuan Barang

Sistem Informasi Pengajuan Barang adalah aplikasi berbasis web yang dirancang untuk mendigitalisasi proses pengajuan, persetujuan, dan pelacakan permintaan barang kantor. Aplikasi ini dibangun menggunakan arsitektur **MVC (Model-View-Controller)** murni dengan **PHP Native** untuk memastikan performa yang ringan dan struktur kode yang terorganisir.

---

## 📂 Struktur Proyek

Berikut adalah hierarki direktori dan file dalam proyek ini:

```text
pengajuan-barang/
├── 📁 assets/              # File statis (CSS, JS, Fonts)
│   └── 📁 css/             # Stylesheet aplikasi
├── 📁 config/              # Konfigurasi sistem
│   └── database.php        # Konfigurasi koneksi PDO MySQL
├── 📁 controllers/         # Logika aplikasi (Handling Request)
│   ├── AuthController.php
│   ├── BarangKeluarController.php
│   ├── BarangMasukController.php
│   ├── DashboardController.php
│   ├── NotifikasiController.php
│   ├── PengajuanBarangController.php
│   ├── StokBarangController.php
│   ├── UserController.php
│   └── UsersController.php
├── 📁 image/               # Aset gambar sistem
├── 📁 models/              # Interaksi Basis Data (Queries)
│   ├── AuditLog.php
│   ├── BarangKeluar.php
│   ├── BarangMasuk.php
│   ├── Notifikasi.php
│   ├── PengajuanBarang.php
│   ├── StokBarang.php
│   └── User.php
├── 📁 uploads/             # Direktori penyimpanan file yang diupload pengguna
├── 📁 views/               # Template tampilan (User Interface)
│   ├── 📁 auth/            # Halaman Login
│   ├── 📁 barang_keluar/   # Manajemen Barang Keluar
│   ├── 📁 barang_masuk/    # Manajemen Barang Masuk
│   ├── 📁 dashboard/       # Dashboard Statistik
│   ├── 📁 layouts/         # Komponen Layout (Header, Sidebar, Footer)
│   ├── 📁 notifikasi/      # Panel Notifikasi
│   ├── 📁 pengajuan_barang/# Alur Pengajuan Barang
│   ├── 📁 stok_barang/     # Manajemen Katalog & Stok
│   └── 📁 users/           # Manajemen Data Pengguna
├── .htaccess               # Konfigurasi URL Rewriting (Short URLs)
├── index.php               # Front Controller (Entry Point Utama)
└── db_pengajuan_barang.sql  # Script Database MySQL
```

---

## 🛠️ Detail Komponen Utama

### 1. **Core Arsitektur**

- **`index.php`**: Berfungsi sebagai _Front Controller_. Semua request diarahkan ke file ini, yang kemudian melakukan _routing_ ke Controller yang sesuai berdasarkan parameter URL.
- **`.htaccess`**: Digunakan untuk membuat URL yang lebih bersih (contoh: `?url=dashboard` menjadi lebih intuitif).

### 2. **Config**

- Menggunakan **PDO (PHP Data Objects)** untuk koneksi database yang lebih aman terhadap _SQL Injection_ dan fleksibel dalam penggunaan driver database.

### 3. **Controllers**

- Memproses input dari pengguna, berinteraksi dengan **Model**, dan menentukan **View** mana yang akan ditampilkan.
- Memiliki validasi hak akses (_Role-Based Access Control_) untuk memastikan fitur hanya bisa diakses oleh role yang berwenang.

### 4. **Models**

- Berisi kumpulan instruksi SQL terstruktur.
- Menggunakan _Prepared Statements_ untuk keamanan data.
- Menangani CRUD (_Create, Read, Update, Delete_) untuk setiap entitas sistem.

### 5. **Views**

- Dipisahkan berdasarkan modul untuk memudahkan pemeliharaan.
- Menggunakan **Bootstrap 5** untuk tampilan yang responsif dan modern.
- **`layouts/`** berisi potongan kode reusable seperti navigasi dan sidebar agar tampilan konsisten di seluruh halaman.

---

## 🗄️ Basis Data

Aplikasi ini menggunakan database MySQL bernama `db_pengajuan_barang` yang terdiri dari beberapa tabel utama:

- `users`: Data akun pengguna dan role.
- `stok_barang`: Katalog produk dan status stok terkini.
- `pengajuan_barang`: Data dokumen pengajuan dari pemohon.
- `barang_masuk` & `barang_keluar`: Logistik pergerakan stok.
- `notifikasi`: Sistem pemberitahuan real-time.
- `audit_log`: Jejak aktivitas seluruh pengguna di sistem.

---

## 🚀 Cara Menjalankan

1. Salin folder proyek ke direktori web server (misal: `C:\laragon\www\`).
2. Buat database baru di MySQL dengan nama `db_pengajuan_barang`.
3. Import file `db_pengajuan_barang.sql` ke database tersebut.
4. Pastikan file `config/database.php` sudah sesuai dengan kredensial MySQL Anda.
5. Akses melalui browser: `http://localhost/pengajuan-barang/`.

---

_Dokumentasi ini dibuat untuk memandu pengembang dalam memahami susunan file dan logika dalam Sistem Informasi Pengajuan Barang._
