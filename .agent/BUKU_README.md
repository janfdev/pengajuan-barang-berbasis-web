# 📖 PANDUAN PENULISAN BUKU — SISTEM INFORMASI PENGAJUAN BARANG

> **Untuk AI:** Baca seluruh dokumen ini terlebih dahulu sebelum mulai menulis isi buku.
> Dokumen ini berisi semua konteks proyek, instruksi penulisan, dan permintaan bab per bab.

---

## 🎯 KONTEKS PROYEK (WAJIB DIPAHAMI AI)

Kamu diminta membantu menulis isi buku akademik (laporan/skripsi/buku tugas akhir) tentang proyek berikut:

| Atribut                | Detail                                                                                |
| ---------------------- | ------------------------------------------------------------------------------------- |
| **Nama Sistem**        | Sistem Informasi Pengajuan Barang                                                     |
| **Tujuan Sistem**      | Mendigitalisasi proses pengajuan, persetujuan, dan pelacakan permintaan barang kantor |
| **Bahasa Pemrograman** | PHP 8 (Native, tanpa framework)                                                       |
| **Pola Arsitektur**    | MVC (Model-View-Controller) dengan URL Router berbasis parameter `?url=`              |
| **Database**           | MySQL (via PDO)                                                                       |
| **Frontend**           | Bootstrap 5, HTML5, CSS3, JavaScript, Chart.js                                        |
| **Web Server Lokal**   | Laragon (Apache)                                                                      |
| **Platform**           | Berbasis Web (diakses melalui browser)                                                |

### 👥 Role Pengguna (3 Role)

1. **Pemohon** — Pengguna biasa yang dapat membuat pengajuan barang, melihat status, dan merevisi jika diminta
2. **Approver** — Pejabat yang berwenang menyetujui (`disetujui`), menolak (`ditolak`), atau meminta revisi (`revisi`) pengajuan
3. **Admin** — Administrator sistem yang mengelola semua data: pengguna, stok barang, barang masuk/keluar, dan laporan

### 🗄️ Tabel Database (8 Tabel)

| Nama Tabel          | Fungsi                                                                                               |
| ------------------- | ---------------------------------------------------------------------------------------------------- |
| `users`             | Data pengguna (id, username, password_hash, name, email, divisi, role)                               |
| `stok_barang`       | Katalog dan stok barang kantor (nama, kategori, spesifikasi, stok, stok_minimum, satuan)             |
| `pengajuan_barang`  | Form pengajuan barang (user_id, nama_barang, jumlah, alasan, tanggal_kebutuhan, status, approved_by) |
| `pengajuan_history` | Riwayat perubahan status pengajuan (timeline tracking)                                               |
| `barang_masuk`      | Pencatatan barang yang diterima/masuk ke gudang                                                      |
| `barang_keluar`     | Pencatatan barang yang keluar/digunakan                                                              |
| `notifikasi`        | Notifikasi real-time untuk setiap perubahan status pengajuan                                         |
| `audit_log`         | Jejak aktivitas semua pengguna (login, logout, perubahan data)                                       |

### ⚙️ Fitur-Fitur Utama Sistem

**Semua Role:**

- Login & Logout dengan PHP Session
- Dashboard dengan statistik dan grafik (Chart.js)
- Sistem notifikasi real-time

**Pemohon:**

- Membuat pengajuan barang (isi form: nama barang, kategori, jumlah, alasan, foto, dokumen pendukung)
- Melihat daftar & detail pengajuan milik sendiri
- Melacak status pengajuan (diajukan → disetujui/ditolak/revisi)
- Merevisi pengajuan jika diminta approver

**Approver:**

- Melihat semua pengajuan yang masuk
- Menyetujui pengajuan
- Menolak pengajuan (dengan alasan penolakan)
- Meminta revisi kepada pemohon (dengan catatan revisi)

**Admin:**

- Semua fitur approver
- Mengelola data pengguna (CRUD + penetapan role)
- Mengelola stok barang (CRUD + peringatan stok minimum)
- Mencatat barang masuk (penerimaan barang dari pengajuan)
- Mencatat barang keluar (pengeluaran barang dari stok)
- Melihat audit log aktivitas sistem

### 🔒 Fitur Keamanan

- **Password**: Di-hash menggunakan `password_hash()` (bcrypt) PHP
- **SQL Injection**: Dicegah dengan PDO Prepared Statement
- **Session**: Validasi session di setiap page controller
- **RBAC**: Setiap fitur diproteksi berdasarkan role pengguna
- **Audit Log**: Semua aktivitas login, logout, dan perubahan data dicatat

---

## 📚 DAFTAR PUSTAKA YANG HARUS DIGUNAKAN

Gunakan referensi berikut di Bab II dan di bagian Daftar Pustaka akhir buku:

1. Pressman, R. S. (2015). _Software Engineering: A Practitioner's Approach_ (8th ed.). McGraw-Hill Education.
2. Jogiyanto, H.M. (2017). _Analisis dan Desain Sistem Informasi_. ANDI Offset, Yogyakarta.
3. Kadir, A. (2018). _Dasar Pemrograman Web Dinamis Menggunakan PHP_. ANDI Offset, Yogyakarta.
4. Rosa A.S., & Shalahuddin, M. (2018). _Rekayasa Perangkat Lunak Terstruktur dan Berorientasi Objek_. Informatika, Bandung.
5. Nielsen, J. (1994). _Usability Engineering_. Academic Press, Boston.
6. **[Tambahkan 2-3 jurnal nasional relevan]** — Contoh topik: "Rancang Bangun Sistem Informasi Pengadaan Barang", "Implementasi RBAC pada Sistem Informasi Perkantoran", "Digitalisasi Pengadaan Barang Kantor Berbasis Web". Format: Penulis (Tahun). Judul. _Nama Jurnal_, Vol(No), halaman.

---

## ✍️ INSTRUKSI PENULISAN UNTUK AI

### Gaya Penulisan:

- Gunakan Bahasa Indonesia yang **formal, akademis, dan baku**
- Setiap sub-bab minimal **3-5 paragraf** yang padat berisi
- Bab II (Landasan Teori) harus **sangat panjang dan mendalam** — ini kontributor halaman terbesar
- Gunakan **kutipan literatur** dari daftar pustaka di atas (minimal setiap sub-bab Bab II ada 1 kutipan)
- Format kutipan: _(Nama Penulis, Tahun)_
- Setiap tabel pengujian (Bab VI) harus memiliki kolom: No | Skenario | Input | Output yang Diharapkan | Output Aktual | Status (Berhasil/Gagal)

### Panjang yang Diharapkan:

| Bab                                                   | Target Halaman      |
| ----------------------------------------------------- | ------------------- |
| Halaman Awal (Cover, Kata Pengantar, Daftar Isi, dll) | ±5 hal              |
| BAB I – Pendahuluan                                   | ±8 hal              |
| BAB II – Landasan Teori                               | ±25 hal             |
| BAB III – Analisis Kebutuhan                          | ±8 hal              |
| BAB IV – Perancangan Sistem                           | ±10 hal             |
| BAB V – Implementasi Sistem                           | ±10 hal             |
| BAB VI – Pengujian Sistem                             | ±8 hal              |
| BAB VII – Keamanan & Pemeliharaan                     | ±6 hal              |
| BAB VIII – Penutup                                    | ±3 hal              |
| Daftar Pustaka, Glosarium, Profil Penulis             | ±4 hal              |
| Lampiran A (User Manual + Screenshot)                 | ±18 hal             |
| Lampiran B (Kamus Data Lengkap)                       | ±5 hal              |
| Lampiran C & D                                        | ±2 hal              |
| **TOTAL**                                             | **±112 halaman** ✅ |

---

## 📝 PERMINTAAN PENULISAN: BAB I — PENDAHULUAN

> **Instruksi ke AI:** Tuliskan isi lengkap BAB I dengan narasi panjang dan akademis.
> Target: **8 halaman penuh** (±4.000 kata).

### BAB I: PENDAHULUAN

#### 1.1 Latar Belakang

Tuliskan narasi yang dimulai dari:

- **Level Makro:** Perkembangan teknologi informasi dan transformasi digital di era industri 4.0; pentingnya digitalisasi proses bisnis internal perusahaan dan perkantoran
- **Level Meso:** Permasalahan umum manajemen pengadaan/pengajuan barang kantor secara manual — tidak efisien, lambat, tidak terlacak, rentan human error, dokumen mudah hilang
- **Level Mikro:** Solusi berupa sistem informasi pengajuan barang berbasis web yang memungkinkan tiga role (pemohon, approver, admin) berinteraksi secara digital, real-time, dan terstruktur
- Akhiri dengan pernyataan mengapa sistem ini perlu dikembangkan

#### 1.2 Rumusan Masalah

Rumuskan dalam bentuk pertanyaan bernomor, misalnya:

1. Bagaimana merancang sistem informasi pengajuan barang yang dapat menggantikan proses manual?
2. Bagaimana mengimplementasikan mekanisme persetujuan berlapis (approval workflow) berbasis role?
3. Bagaimana memastikan keamanan data dan jejak aktivitas dalam sistem?
4. Bagaimana sistem dapat memberikan informasi stok barang secara real-time kepada admin?

#### 1.3 Tujuan Penulisan

Sesuaikan dengan rumusan masalah, gunakan kata "Merancang...", "Mengimplementasikan...", "Menguji..."

#### 1.4 Manfaat Penulisan

Bagi dua kelompok:

- **Bagi Akademisi:** Referensi pengembangan sistem berbasis PHP MVC, RBAC, dan approval workflow
- **Bagi Praktisi/Perkantoran:** Solusi nyata pengganti proses manual, penghematan waktu, transparansi pengajuan

#### 1.5 Ruang Lingkup Penulisan

Sebutkan batasan topik: sistem berbasis web lokal (Laragon), tiga role pengguna, fitur-fitur yang dibahas (pengajuan, approval, stok, barang masuk/keluar, notifikasi, audit log)

#### 1.6 Sistematika Penulisan

Jelaskan isi setiap BAB secara singkat (dari BAB I hingga BAB VIII + Lampiran)

#### 1.7 Batasan Pengembangan Sistem

- Sistem berjalan di lingkungan lokal (tidak di-deploy ke server publik)
- Belum terintegrasi dengan sistem keuangan/ERP
- Notifikasi berbasis in-app, belum ada notifikasi email/SMS
- Laporan belum dapat diekspor ke PDF (hanya tampilan browser)

---

## 📝 PERMINTAAN PENULISAN: BAB II — LANDASAN TEORI

> **Instruksi ke AI:** Ini bab terpanjang dan terpenting. Setiap sub-bab harus **minimal 4-6 paragraf** dengan kutipan literatur. Target: **25 halaman penuh** (±12.000 kata).

### BAB II: LANDASAN TEORI

#### 2.1 Konsep Sistem Informasi & Transformasi Digital di Lingkungan Perkantoran

- Definisi sistem informasi menurut beberapa ahli (Jogiyanto, Laudon & Laudon)
- Komponen sistem informasi (Input, Proses, Output, Feedback)
- Transformasi digital dan manfaatnya bagi organisasi modern
- Relevansi dengan otomasi proses pengajuan barang kantor

#### 2.2 Sistem Informasi Berbasis Web & Arsitektur MVC (Model-View-Controller)

- Definisi dan sejarah singkat aplikasi berbasis web
- Arsitektur Client-Server dalam konteks web application
- Pola desain MVC: pengertian Model, View, Controller dan alur kerjanya
- Keuntungan penggunaan pola MVC (separation of concern, kemudahan pemeliharaan)
- Implementasi MVC Native dengan PHP (tanpa framework)

#### 2.3 Konsep Basis Data Relasional (RDBMS) & MySQL

- Definisi basis data dan DBMS
- Konsep basis data relasional, tabel, primary key, foreign key
- MySQL sebagai sistem manajemen basis data populer
- PHP Data Objects (PDO) sebagai lapisan abstraksi akses database
- Keunggulan PDO dibanding mysql*\* dan mysqli*\* (prepared statement, multi-database)

#### 2.4 Konsep Role-Based Access Control (RBAC) — Pemohon, Approver, Admin

- Definisi RBAC dan pentingnya dalam sistem multi-pengguna
- Komponen RBAC: Users, Roles, Permissions
- Penerapan RBAC dalam sistem pengajuan barang (3 role dengan hak akses berbeda)
- Perbandingan RBAC dengan model akses lain (DAC, MAC)
- Manfaat RBAC: keamanan, fleksibilitas, kemudahan administrasi

#### 2.5 Konsep Autentikasi dan Manajemen Session (PHP Session & Password Hashing)

- Definisi autentikasi dan otorisasi
- Mekanisme session PHP: bagaimana session dimulai, disimpan, dan dihapus
- Keamanan password: bcrypt dan fungsi `password_hash()` / `password_verify()` di PHP
- Ancaman terkait autentikasi: brute force, session hijacking, credential stuffing
- Best practice keamanan autentikasi web

#### 2.6 Konsep Manajemen Inventaris & Stok Barang

- Definisi manajemen inventaris dalam konteks organisasi
- Jenis-jenis inventaris kantor (ATK, Elektronik, Furniture, dll)
- Konsep stok minimum dan peringatan stok (reorder point)
- Pentingnya akurasi data stok dalam mendukung pengambilan keputusan
- Alur pergerakan barang: masuk → stok → keluar

#### 2.7 Konsep Alur Persetujuan (Approval Workflow) dalam Sistem Perkantoran

- Definisi workflow dan approval workflow
- Pentingnya mekanisme persetujuan berlapis dalam pengadaan barang
- Status-status dalam approval workflow: diajukan, disetujui, ditolak, revisi
- Peran timeline/history dalam transparansi proses persetujuan
- Digitalisasi approval workflow vs. persetujuan manual (tanda tangan fisik)

#### 2.8 Konsep Audit Log dan Jejak Aktivitas Sistem

- Definisi audit log dan fungsinya dalam keamanan sistem
- Informasi yang lazim dicatat: waktu, pengguna, aksi, tabel, nilai lama, nilai baru
- Manfaat audit log: accountability, forensik digital, compliance
- Implementasi audit log dalam PHP dan penyimpanannya di database

#### 2.9 Konsep Notifikasi Real-time dalam Aplikasi Web

- Definisi notifikasi aplikasi dan kegunaannya
- Pendekatan implementasi notifikasi: polling, long polling, WebSocket
- Notifikasi in-app berbasis database (pendekatan yang digunakan dalam sistem ini)
- Klasifikasi notifikasi: info, success, warning, danger
- Manfaat notifikasi bagi pengguna: kecepatan respons, tidak ada pengajuan yang terlewat

#### 2.10 Konsep Keamanan Aplikasi Web (SQL Injection, XSS, CSRF)

- Ancaman utama keamanan aplikasi web (OWASP Top 10)
- SQL Injection: cara kerja serangan dan pencegahan dengan prepared statement PDO
- Cross-Site Scripting (XSS): cara kerja dan pencegahan dengan htmlspecialchars()
- Cross-Site Request Forgery (CSRF): cara kerja dan pencegahan dengan token
- Defense in depth: pendekatan keamanan berlapis

#### 2.11 Arsitektur Aplikasi Pemrograman Web dengan PHP & PDO

- Sejarah dan perkembangan PHP sebagai bahasa server-side
- PHP 8: fitur-fitur baru dan peningkatan performa
- URL Routing sederhana berbasis query string (?url=controller/method)
- Konsep autoloading class di PHP (spl_autoload_register)
- Peran file index.php sebagai front controller (single entry point)

#### 2.12 Siklus Hidup Pengembangan Sistem (SDLC) - Model Waterfall

- Definisi SDLC dan pentingnya dalam pengembangan perangkat lunak
- Model Waterfall: fase-fase (Requirements, Design, Implementation, Testing, Maintenance)
- Kelebihan dan kekurangan model Waterfall
- Alasan pemilihan Waterfall untuk proyek lab/akademis (terstruktur, dapat diprediksi)
- Keterkaitan setiap fase dengan bab-bab dalam buku ini

#### 2.13 Pemodelan Sistem dengan UML (Use Case Diagram & ERD)

- Definisi UML (Unified Modeling Language)
- Use Case Diagram: elemen-elemen (actor, use case, relationship) dan cara membacanya
- Entity Relationship Diagram (ERD): entitas, atribut, relasi, kardinalitas
- Notasi ERD yang digunakan (Chen / Crow's Foot)
- Peran UML dan ERD sebagai "blueprint" sistem sebelum coding

#### 2.14 Konsep Frontend: HTML, CSS, dan Bootstrap 5

- Peran HTML5 dalam membangun struktur halaman web semantik
- CSS3 dan perannya dalam tampilan visual
- Bootstrap 5: definisi, konsep grid system, komponen UI (card, table, form, modal, navbar)
- Mobile-first design dan responsivitas
- Integrasi Bootstrap dengan PHP view template

#### 2.15 Metode Pengujian Perangkat Lunak (Black Box Testing)

- Definisi pengujian perangkat lunak dan kepentingannya
- Perbedaan Black Box Testing vs. White Box Testing
- Teknik Black Box Testing: Equivalence Partitioning, Boundary Value Analysis
- Cara membuat tabel skenario pengujian yang baik
- Tolok ukur keberhasilan pengujian (semua skenario Berhasil)

#### 2.16 Konsep Web Server Lokal — Laragon & Apache

- Definisi web server dan fungsinya dalam menjalankan aplikasi PHP
- Pengenalan Laragon: kelebihan dibanding XAMPP/WAMP (ringan, cepat, modern)
- Apache sebagai web server: konfigurasi virtual host dan .htaccess
- Peran file .htaccess dalam URL rewriting untuk sistem routing
- MySQL yang bundled dalam Laragon sebagai database server lokal

#### 2.17 Mekanisme Komunikasi HTTP (GET & POST dalam PHP)

- Definisi protokol HTTP dan siklus request-response
- Perbedaan metode GET dan POST
- Penggunaan $\_GET dan $\_POST dalam PHP
- Keamanan data pada formulir web
- Penggunaan header() PHP untuk redirect setelah proses POST (PRG Pattern)

#### 2.18 Prinsip Dasar UI/UX dalam Aplikasi Bisnis Internal

- Definisi UI (User Interface) dan UX (User Experience)
- Prinsip usability Nielsen: learnability, efficiency, memorability, errors, satisfaction
- Pentingnya desain yang intuitif untuk pengguna non-teknis (staf kantor)
- Konsistensi desain: warna, tipografi, ikon
- Responsivitas sebagai kebutuhan dasar UI bisnis modern

#### 2.19 Konsep Sistem Pengadaan Barang Digital (E-Procurement) dalam Organisasi

- Definisi pengadaan barang (procurement) di lingkungan perkantoran
- Transformasi dari pengadaan manual ke digital (e-procurement)
- Komponen e-procurement: katalog digital, form permintaan digital, approval digital
- Manfaat e-procurement: efisiensi, transparansi, akuntabilitas, penghematan biaya
- Keterkaitan sistem yang dibangun dengan konsep e-procurement

#### 2.20 Tinjauan Penelitian Terdahulu (State of the Art)

- [AI: Masukkan minimal 3 tinjauan jurnal/penelitian sebelumnya yang relevan]
- Format per tinjauan: Nama peneliti, tahun, judul, metode, hasil, dan perbedaan dengan sistem ini
- Topik jurnal yang relevan:
  1. Sistem informasi pengadaan/pengajuan barang berbasis web di lingkungan pemerintah/swasta
  2. Implementasi Role-Based Access Control pada sistem informasi perkantoran
  3. Digitalisasi approval workflow dalam manajemen aset kantor

---

## 📝 PERMINTAAN PENULISAN: BAB III — ANALISIS KEBUTUHAN SISTEM

> **Target: 8 halaman** (±4.000 kata)

### BAB III: ANALISIS KEBUTUHAN SISTEM

#### 3.1 Analisis Sistem yang Sedang Berjalan (Proses Manual)

Gambarkan alur pengajuan barang secara manual:

- Pemohon mengisi formulir kertas
- Diserahkan ke atasan untuk tanda tangan persetujuan
- Diserahkan ke bagian gudang/pengadaan
- Proses lambat, tidak ada tracking, dokumen bisa hilang

#### 3.2 Analisis Permasalahan (Pain Points)

Uraikan masalah-masalah dari sistem manual:

1. Tidak ada transparansi status pengajuan
2. Proses lambat (menunggu fisik/tanda tangan)
3. Data pengajuan tidak tersimpan dengan baik
4. Tidak ada notifikasi otomatis
5. Stok tidak terpantau secara real-time
6. Sulit membuat laporan/rekap

#### 3.3 Analisis Kebutuhan Fungsional

Buat tabel kebutuhan fungsional per role:

**Pemohon:**
| Kode | Fitur | Deskripsi |
|---|---|---|
| F-01 | Login | Masuk ke sistem dengan username & password |
| F-02 | Buat Pengajuan | Mengisi form pengajuan barang dengan upload foto/dokumen |
| F-03 | Lihat Status | Melihat daftar & detail pengajuan beserta statusnya |
| F-04 | Revisi Pengajuan | Mengedit pengajuan yang diminta direvisi |
| F-05 | Notifikasi | Menerima notifikasi perubahan status |

**Approver:**
| Kode | Fitur | Deskripsi |
|---|---|---|
| F-06 | Lihat Semua Pengajuan | Melihat semua pengajuan yang masuk |
| F-07 | Setujui Pengajuan | Mengubah status ke "disetujui" |
| F-08 | Tolak Pengajuan | Mengubah status ke "ditolak" dengan alasan |
| F-09 | Minta Revisi | Mengubah status ke "revisi" dengan catatan |

**Admin:**
| Kode | Fitur | Deskripsi |
|---|---|---|
| F-10 | Kelola Pengguna | CRUD pengguna & penetapan role |
| F-11 | Kelola Stok Barang | CRUD stok barang, pantau stok minimum |
| F-12 | Input Barang Masuk | Mencatat penerimaan barang dari pengajuan |
| F-13 | Input Barang Keluar | Mencatat pengeluaran barang dari stok |
| F-14 | Lihat Audit Log | Melihat jejak seluruh aktivitas sistem |

#### 3.4 Analisis Kebutuhan Non-Fungsional

| Atribut         | Deskripsi                                                                   |
| --------------- | --------------------------------------------------------------------------- |
| Keamanan        | Password di-hash, session tervalidasi, query menggunakan prepared statement |
| Performa        | Halaman dimuat dalam < 3 detik pada jaringan lokal                          |
| Usability       | Antarmuka intuitif, dapat dioperasikan tanpa pelatihan khusus               |
| Reliabilitas    | Sistem dapat berjalan stabil di lingkungan Laragon/Apache                   |
| Maintainability | Kode terstruktur MVC, mudah dimodifikasi dan dikembangkan                   |

#### 3.5 Analisis Pengguna & Karakteristik Aktor

Uraikan setiap aktor (pemohon, approver, admin) dengan karakteristiknya

#### 3.6 Analisis Proses Bisnis

Deskripsikan alur dengan teks dan referensikan ke flowchart di Bab IV:
Pengajuan dibuat → Status "Diajukan" → Approver review → [Disetujui / Ditolak / Revisi] → Jika Revisi: Pemohon edit ulang → Approver review lagi → Selesai

#### 3.7 Analisis Kelayakan Sistem

- **Teknis:** Software open-source (PHP, MySQL, Apache), dapat dijalankan di hardware standar
- **Operasional:** Antarmuka mudah digunakan, pelatihan minimal
- **Ekonomi:** Menghemat biaya kertas, tinta, dan waktu administrasi

---

## 📝 PERMINTAAN PENULISAN: BAB IV — PERANCANGAN SISTEM

> **Target: 10 halaman** (±5.000 kata)

### BAB IV: PERANCANGAN SISTEM

#### 4.1 Gambaran Umum Perancangan Sistem

Penjelasan naratif tentang pendekatan perancangan yang digunakan

#### 4.2 Perancangan Arsitektur Sistem

- Gambarkan topologi MVC
- Jelaskan alur request: Browser → index.php (Router) → Controller → Model → View → Browser
- Jelaskan struktur folder: `controllers/`, `models/`, `views/`, `config/`, `assets/`

#### 4.3 Perancangan Basis Data

**4.3.1 Entity Relationship Diagram (ERD)**
Deskripsikan entitas dan relasinya:

- `users` -(1:N)→ `pengajuan_barang` (satu user bisa buat banyak pengajuan)
- `users` -(1:N)→ `pengajuan_barang`.approved_by (satu approver bisa setujui banyak pengajuan)
- `pengajuan_barang` -(1:N)→ `pengajuan_history` (satu pengajuan punya banyak riwayat)
- `pengajuan_barang` -(1:N)→ `barang_masuk` (satu pengajuan bisa ada banyak barang masuk)
- `pengajuan_barang` -(1:N)→ `notifikasi`
- `stok_barang` -(1:N)→ `barang_keluar`
- `users` -(1:N)→ `audit_log`
- [Instruksi: Sertakan gambar ERD atau deskripsi detail untuk digambar sendiri]

**4.3.2 Struktur Tabel (Kamus Data Ringkas)**

Jelaskan minimal kolom penting setiap tabel:

**Tabel `users`:**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT(11) AUTO_INCREMENT PK | ID unik pengguna |
| username | VARCHAR(50) UNIQUE | Nama login unik |
| password | VARCHAR(255) | Password ter-hash bcrypt |
| name | VARCHAR(100) | Nama lengkap |
| email | VARCHAR(100) | Email pengguna |
| divisi | VARCHAR(100) | Divisi/departemen |
| role | ENUM('pemohon','approver','admin') | Role akses pengguna |

**Tabel `pengajuan_barang`:**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT(11) AUTO_INCREMENT PK | ID unik pengajuan |
| user_id | INT(11) FK → users.id | Siapa yang mengajukan |
| nama_barang | VARCHAR(200) | Nama barang yang diminta |
| kategori | VARCHAR(50) | Kategori barang |
| jumlah | INT(11) | Jumlah yang diminta |
| alasan_pengajuan | TEXT | Alasan kebutuhan barang |
| tanggal_kebutuhan | DATE | Kapan barang dibutuhkan |
| gambar_barang | VARCHAR(255) | Path file foto barang |
| status | ENUM('diajukan','disetujui','ditolak','revisi') | Status pengajuan |
| approved_by | INT(11) FK → users.id | Admin/approver yang menindaklanjuti |
| rejection_reason | TEXT | Alasan penolakan (jika ditolak) |
| revision_note | TEXT | Catatan revisi (jika diminta revisi) |

_(Lanjutkan untuk tabel lainnya: stok_barang, barang_masuk, barang_keluar, notifikasi, pengajuan_history, audit_log)_

#### 4.4 Pemodelan UML dan Skenario Sistem

**4.4.1 Use Case Diagram**
_(Instruksi: Insert gambar Use Case Diagram atau deskripsikan untuk digambar)_

Aktor: Pemohon, Approver, Admin
Use Cases utama:

- Pemohon: Login, Buat Pengajuan, Lihat Pengajuan, Revisi Pengajuan, Cek Notifikasi
- Approver: Login, Lihat Semua Pengajuan, Setujui/Tolak/Revisi, Cek Notifikasi
- Admin: Semua Approver + Kelola User, Kelola Stok, Barang Masuk, Barang Keluar, Audit Log

**4.4.2 Tabel Skenario Use Case**

**Skenario UC-01: Login**
| Elemen | Detail |
|---|---|
| Nama Use Case | Login |
| Aktor | Pemohon, Approver, Admin |
| Kondisi Awal | Pengguna belum login, halaman login ditampilkan |
| Alur Utama | 1. Pengguna memasukkan username & password → 2. Sistem memverifikasi dengan database → 3. Jika valid, session dibuat, redirect ke Dashboard |
| Alur Alternatif | Jika username/password salah, tampilkan pesan error, kembali ke halaman login |
| Kondisi Akhir | Pengguna masuk ke Dashboard sesuai role-nya |

_(Buat 6 skenario serupa untuk: Buat Pengajuan, Setujui Pengajuan, Tolak Pengajuan, Revisi Pengajuan, Kelola Stok, Input Barang Masuk)_

#### 4.5 Perancangan Antarmuka (Wireframe / Mockup)

Deskripsikan setiap halaman utama:

- Halaman Login: form username, password, tombol masuk
- Dashboard: header (nama user, notifikasi bell), sidebar navigasi, area konten (card statistik, grafik)
- Halaman Pengajuan: tabel daftar pengajuan dengan kolom status berwarna
- Form Buat Pengajuan: input nama barang, kategori, jumlah, alasan, tanggal kebutuhan, upload foto
  _(Instruksi: Insert gambar wireframe/mockup untuk setiap halaman)_

#### 4.6 Perancangan Alur Proses (Flowchart)

Deskripsikan Flowchart Pengajuan Barang:
Start → Login → Buat Pengajuan → Status "Diajukan" → Approver Membuka Pengajuan → [Decision: Setujui?] → Yes: Status "Disetujui" → End / No: [Decision: Tolak?] → Yes: Status "Ditolak" → End / No: Status "Revisi", Kirim Notifikasi ke Pemohon → Pemohon Revisi Pengajuan → Kembali ke "Approver Membuka Pengajuan"

---

## 📝 PERMINTAAN PENULISAN: BAB V — IMPLEMENTASI SISTEM

> **Target: 10 halaman** (±5.000 kata)
> **Penting: TANPA menampilkan source code!** Hanya penjelasan logika, cara kerja, dan screenshot UI

### BAB V: IMPLEMENTASI SISTEM

#### 5.1 Lingkungan Pengembangan Sistem

**Perangkat Lunak (Software):**
| Software | Versi | Fungsi |
|---|---|---|
| Laragon | 6.0 | Web Server Lokal (Apache + MySQL) |
| PHP | 8.x | Bahasa pemrograman server-side |
| MySQL | 8.x | Sistem manajemen basis data |
| Bootstrap | 5.x | Framework CSS frontend |
| Chart.js | Latest | Library grafik JavaScript |
| Visual Studio Code | Latest | Text Editor / IDE |
| Browser | Chrome/Firefox/Edge | Pengujian tampilan |

**Perangkat Keras (Hardware) Minimum:**
| Hardware | Spesifikasi |
|---|---|
| Prosesor | Intel Core i3 / setara |
| RAM | 4 GB |
| Storage | 500 MB ruang kosong |
| Layar | Resolusi minimal 1366x768 |

#### 5.2 Struktur Folder dan Modularitas Aplikasi

Jelaskan struktur folder proyek:

```
pengajuan-barang/
├── index.php              ← Front Controller (Router)
├── .htaccess              ← URL Rewriting
├── db_pengajuan_barang.sql ← Script Basis Data
├── config/
│   └── database.php       ← Konfigurasi koneksi PDO
├── controllers/           ← Logic handler (8 controller)
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── PengajuanBarangController.php
│   ├── BarangMasukController.php
│   ├── BarangKeluarController.php
│   ├── StokBarangController.php
│   ├── UserController.php / UsersController.php
│   └── NotifikasiController.php
├── models/                ← Akses database (7 model)
│   ├── User.php
│   ├── PengajuanBarang.php
│   ├── BarangMasuk.php
│   ├── BarangKeluar.php
│   ├── StokBarang.php
│   ├── Notifikasi.php
│   └── AuditLog.php
├── views/                 ← Tampilan GUI (9 folder)
│   ├── layouts/           ← Template (header, sidebar, footer)
│   ├── auth/              ← Login page
│   ├── dashboard/         ← Dashboard
│   ├── pengajuan_barang/  ← Halaman pengajuan
│   ├── barang_masuk/
│   ├── barang_keluar/
│   ├── stok_barang/
│   ├── notifikasi/
│   └── users/
├── assets/                ← CSS, JS, Bootstrap
└── uploads/               ← File upload (foto, dokumen)
```

#### 5.3 Implementasi Basis Data

- Jelaskan cara membuat database: import file `db_pengajuan_barang.sql` via phpMyAdmin atau Laragon
- Jelaskan konfigurasi koneksi di `config/database.php` menggunakan PDO
- Jelaskan relasi antar tabel via foreign key (referensikan ke ERD di Bab IV)
- Sebutkan data awal (seed): 3 user default (admin, approver, pemohon), 14 item stok barang

#### 5.4 Implementasi Antarmuka & Fitur Utama

**5.4.1 Autentikasi: Halaman Login**
_[Instruksi: Masukkan screenshot halaman Login]_
Jelaskan:

- Form dengan input username dan password
- Proses: AuthController menerima POST → panggil User::login() → verifikasi password_verify() → buat session → redirect dashboard
- Jika gagal: session flash error ditampilkan di halaman login
- Setelah login berhasil: AuditLog mencatat aksi LOGIN

**5.4.2 Dashboard**
_[Instruksi: Masukkan screenshot Dashboard (tampilan Admin)]_
_[Instruksi: Masukkan screenshot Dashboard (tampilan Pemohon)]_
Jelaskan:

- Card statistik: Total Pengajuan, Diajukan (pending), Disetujui, Ditolak, Revisi
- Grafik Donat (Chart.js): distribusi pengajuan per kategori
- Grafik Batang (Chart.js): tren pengajuan 6 bulan terakhir
- Peringatan Stok Minimum: khusus Admin, tampil jika ada barang di bawah stok_minimum
- Dashboard adaptif per role: pemohon hanya lihat statistik pengajuannya sendiri

**5.4.3 Modul Pengajuan Barang (Pemohon)**
_[Instruksi: Masukkan screenshot Daftar Pengajuan (tabel dengan badge status warna)]_
_[Instruksi: Masukkan screenshot Form Buat Pengajuan]_
_[Instruksi: Masukkan screenshot Halaman Detail Pengajuan (dengan timeline history)]_
Jelaskan alur:

- Pemohon mengisi form dengan: nama barang, kategori, jumlah, spesifikasi, alasan, tanggal kebutuhan, upload foto barang, upload dokumen pendukung
- Data tersimpan ke tabel `pengajuan_barang` dengan status awal "diajukan"
- Riwayat awal otomatis tersimpan ke `pengajuan_history`
- Notifikasi dikirim ke semua Approver

**5.4.4 Modul Persetujuan Pengajuan (Approver)**
_[Instruksi: Masukkan screenshot Halaman Review Pengajuan (tombol Setujui/Tolak/Revisi)]_
Jelaskan alur:

- Approver melihat semua pengajuan yang berstatus "diajukan"
- Tombol "Setujui": ubah status, simpan approved_by, catat history, kirim notifikasi ke pemohon
- Tombol "Tolak": muncul modal input alasan penolakan, simpan rejection_reason, ubah status
- Tombol "Revisi": muncul modal input catatan revisi, simpan revision_note, ubah status ke "revisi"

**5.4.5 Modul Manajemen Stok Barang (Admin)**
_[Instruksi: Masukkan screenshot Halaman Daftar Stok Barang (dengan highlight merah stok minimum)]_
_[Instruksi: Masukkan screenshot Form Tambah/Edit Stok Barang]_
Jelaskan:

- Admin dapat menambah, mengedit, dan menghapus barang stok
- Sistem otomatis memberi tanda peringatan jika `stok <= stok_minimum`
- Kategori barang: Elektronik, Furniture, ATK, dan lainnya

**5.4.6 Modul Barang Masuk & Barang Keluar (Admin)**
_[Instruksi: Masukkan screenshot Form Input Barang Masuk]_
_[Instruksi: Masukkan screenshot Form Input Barang Keluar]_
Jelaskan:

- Barang Masuk: Admin mencatat penerimaan barang yang berasal dari pengajuan yang disetujui; stok otomatis bertambah
- Barang Keluar: Admin mencatat pengeluaran barang dari stok; stok otomatis berkurang
- Kedua modul memiliki fitur upload bukti file

**5.4.7 Modul Notifikasi**
_[Instruksi: Masukkan screenshot Panel Notifikasi (dropdown bell icon di navbar)]_
Jelaskan:

- Setiap perubahan status pengajuan otomatis membuat record baru di tabel `notifikasi`
- Tampil sebagai badge angka di ikon lonceng navbar
- Klik notifikasi: tandai sebagai terbaca (is_read = 1)

**5.4.8 Modul Manajemen Pengguna (Admin)**
_[Instruksi: Masukkan screenshot Halaman Daftar Pengguna]_
_[Instruksi: Masukkan screenshot Form Tambah/Edit Pengguna]_
Jelaskan:

- Admin dapat menambah pengguna baru, mengedit data, dan menghapus pengguna
- Role pengguna dapat diubah (pemohon ↔ approver ↔ admin)
- Password pengguna baru di-hash otomatis saat penyimpanan

---

## 📝 PERMINTAAN PENULISAN: BAB VI — PENGUJIAN SISTEM

> **Target: 8 halaman** (±4.000 kata)

### BAB VI: PENGUJIAN SISTEM

#### 6.1 Tujuan dan Pendekatan Pengujian

Jelaskan tujuan dan pendekatan black box testing terhadap sistem ini

#### 6.2 Metode Pengujian (Black Box Testing)

Jelaskan konsep black box testing (referensi ke Bab II sub 2.15) dan bagaimana diterapkan

#### 6.3 Skenario dan Hasil Pengujian

**6.3.1 Tabel Pengujian: Login & Logout**
| No | Skenario | Input | Output Diharapkan | Output Aktual | Status |
|---|---|---|---|---|---|
| 1 | Login dengan data valid | username: admin, password: password123 | Redirect ke Dashboard Admin | Redirect ke Dashboard Admin | ✅ Berhasil |
| 2 | Login dengan password salah | username: admin, password: salah | Pesan "Username atau Password salah!" | Pesan error muncul | ✅ Berhasil |
| 3 | Login dengan username tidak ada | username: tidakada, password: xxx | Pesan "Username atau Password salah!" | Pesan error muncul | ✅ Berhasil |
| 4 | Logout | Klik tombol Logout | Session dihapus, redirect ke halaman login | Redirect ke login | ✅ Berhasil |
| 5 | Akses halaman tanpa login | Akses URL ?url=dashboard langsung | Redirect ke halaman login | Redirect ke login | ✅ Berhasil |

_(Buat tabel serupa — minimal 4-5 baris — untuk setiap sub-bab berikut:)_

- **6.3.2** Pengujian Buat Pengajuan Barang (input kosong, input valid lengkap, upload foto)
- **6.3.3** Pengujian Persetujuan & Penolakan (klik setujui, klik tolak tanpa alasan, klik tolak dengan alasan)
- **6.3.4** Pengujian Revisi Pengajuan (submit revisi dengan data baru)
- **6.3.5** Pengujian Manajemen Stok Barang (tambah stok, edit, hapus, cek peringatan minimum)
- **6.3.6** Pengujian Barang Masuk & Barang Keluar (input valid, input dengan jumlah 0)
- **6.3.7** Pengujian Notifikasi (notifikasi muncul, tandai terbaca, badge berkurang)
- **6.3.8** Pengujian Manajemen Pengguna (tambah user, edit role, hapus user)

**6.3.9 Tabel Bug dan Tindakan Perbaikan**
| No | Deskripsi Bug | Langkah Repro | Dampak | Status Perbaikan |
|---|---|---|---|---|
_(Isi dengan minimal 3-5 bug yang ditemukan dan cara mengatasinya)_

#### 6.4 Evaluasi Hasil Pengujian

Rangkum hasil seluruh pengujian: berapa skenario total, berapa yang berhasil, berapa yang gagal, apa kesimpulannya

---

## 📝 PERMINTAAN PENULISAN: BAB VII — KEAMANAN DAN PEMELIHARAAN

> **Target: 6 halaman** (±3.000 kata)

### BAB VII: KEAMANAN DAN PEMELIHARAAN SISTEM

#### 7.1 Analisis Keamanan Sistem — Pendekatan Berlapis

Jelaskan konsep defense in depth yang diterapkan

#### 7.2 Pengamanan Autentikasi dan Enkripsi Kredensial

- Penjelasan bcrypt dan mengapa aman (salting, work factor)
- Fungsi password_hash() dan password_verify() PHP
- Tidak menyimpan password dalam bentuk plaintext

#### 7.3 Proteksi Hak Akses Berlapis (Session Check & RBAC)

- Setiap method controller memeriksa session dulu
- Pemeriksaan role sebelum menampilkan/menjalankan fitur tertentu
- Contoh: halaman barang masuk hanya bisa diakses admin

#### 7.4 Validasi Input dan Sanitasi Data

- PDO Prepared Statement: cara kerjanya dan mengapa mencegah SQL Injection
- htmlspecialchars() untuk mencegah XSS pada output data
- Validasi sisi server (cek field tidak kosong, format file upload)

#### 7.5 Audit Log sebagai Mekanisme Akuntabilitas

- Setiap LOGIN, LOGOUT, dan perubahan data dicatat di tabel audit_log
- Informasi yang dicatat: user_id, aksi, tabel, record yang diubah, IP address, user agent, waktu
- Manfaat untuk investigasi jika terjadi insiden keamanan

#### 7.6 Strategi Pemeliharaan dan Backup Database

- Cara backup database via phpMyAdmin (export SQL)
- Jadwal backup yang disarankan (harian/mingguan)
- Prosedur restore database dari file backup

#### 7.7 Rencana Pengembangan Lanjutan

- Notifikasi Email (SMTP) saat status pengajuan berubah
- Ekspor laporan ke PDF menggunakan library dompdf
- Integrasi dengan sistem ERP perusahaan
- Fitur dashboard analitik yang lebih canggih
- Deployment ke cloud server (hosting publik)

#### 7.8 Pertanyaan Evaluasi dan Diskusi Studi Kasus

1. Apa yang akan terjadi jika mekanisme RBAC tidak diimplementasikan pada sistem ini? Jelaskan risiko yang mungkin timbul.
2. Mengapa menggunakan PDO Prepared Statement lebih aman dibandingkan menggabungkan langsung variabel ke dalam query SQL?
3. Jika sistem ini ingin di-deploy ke server publik, aspek keamanan apa saja yang perlu ditingkatkan?
4. Bagaimana audit log dapat membantu dalam penyelidikan insiden keamanan atau penyalahgunaan sistem?
5. Apa perbedaan mendasar antara proses pengajuan barang manual dan sistem digital ini dari sisi efisiensi, transparansi, dan akuntabilitas?

---

## 📝 PERMINTAAN PENULISAN: BAB VIII — PENUTUP

> **Target: 3 halaman** (±1.500 kata)

### BAB VIII: PENUTUP

#### 8.1 Kesimpulan

Rangkum pencapaian proyek:

1. Berhasil membangun sistem informasi pengajuan barang berbasis web dengan PHP Native MVC
2. Berhasil mengimplementasikan RBAC dengan 3 role (Pemohon, Approver, Admin) yang berbeda hak aksesnya
3. Berhasil mendigitalisasi alur approval workflow yang sebelumnya dilakukan secara manual
4. Sistem dilengkapi fitur keamanan: password hashing, PDO prepared statement, session validation, dan audit log
5. Sistem telah diuji menggunakan black box testing dengan hasil yang memuaskan

#### 8.2 Keterbatasan Sistem

1. Sistem hanya berjalan di lingkungan lokal (Laragon), belum di-deploy ke server publik
2. Belum ada notifikasi email/push notification — hanya notifikasi in-app
3. Laporan belum dapat diekspor ke format PDF atau Excel
4. Belum ada fitur reset password mandiri oleh pengguna

#### 8.3 Saran Pengembangan

Berikan saran konkret untuk pengembangan lanjutan (lihat 7.7)

---

## 📸 DAFTAR SCREENSHOT YANG DIBUTUHKAN

> Screenshots berikut diambil dari aplikasi yang berjalan di `http://localhost/pengajuan-barang`
> Gunakan akun: admin / password123 | approver / password123 | pemohon / password123

### Untuk BAB V (Implementasi) & LAMPIRAN A:

| No  | Screenshot                                     | URL/Cara Akses                       | Role           |
| --- | ---------------------------------------------- | ------------------------------------ | -------------- |
| 1   | Halaman Login                                  | `http://localhost/pengajuan-barang`  | —              |
| 2   | Pesan Error Login (password salah)             | Login dengan password salah          | —              |
| 3   | Dashboard Admin (statistik + grafik)           | Login sebagai admin, lihat dashboard | Admin          |
| 4   | Dashboard Pemohon                              | Login sebagai pemohon                | Pemohon        |
| 5   | Peringatan Stok Rendah di Dashboard            | Dashboard admin, scroll ke bawah     | Admin          |
| 6   | Daftar Pengajuan Barang (semua status)         | `?url=pengajuan-barang`              | Admin/Approver |
| 7   | Daftar Pengajuan Saya                          | `?url=pengajuan-barang`              | Pemohon        |
| 8   | Form Buat Pengajuan Barang                     | `?url=pengajuan-barang/create`       | Pemohon        |
| 9   | Detail Pengajuan + Timeline History            | Klik detail pengajuan mana saja      | Semua          |
| 10  | Halaman Review Pengajuan (Approver)            | Klik "Review" pada pengajuan         | Approver       |
| 11  | Modal Penolakan (isi alasan)                   | Klik "Tolak" pada pengajuan          | Approver       |
| 12  | Modal Revisi (isi catatan)                     | Klik "Revisi" pada pengajuan         | Approver       |
| 13  | Daftar Stok Barang (dengan peringatan minimum) | `?url=stok-barang`                   | Admin          |
| 14  | Form Tambah/Edit Stok Barang                   | `?url=stok-barang/create`            | Admin          |
| 15  | Daftar Barang Masuk                            | `?url=barang-masuk`                  | Admin          |
| 16  | Form Input Barang Masuk                        | `?url=barang-masuk/create`           | Admin          |
| 17  | Daftar Barang Keluar                           | `?url=barang-keluar`                 | Admin          |
| 18  | Form Input Barang Keluar                       | `?url=barang-keluar/create`          | Admin          |
| 19  | Panel Notifikasi (dropdown terbuka)            | Klik ikon lonceng di navbar          | Semua          |
| 20  | Halaman Daftar Semua Notifikasi                | `?url=notifikasi`                    | Semua          |
| 21  | Daftar Pengguna (tabel dengan kolom role)      | `?url=users`                         | Admin          |
| 22  | Form Tambah/Edit Pengguna                      | `?url=users/create`                  | Admin          |

### Untuk Implementasi Teknis:

| No  | Screenshot                                     | Keterangan                                       |
| --- | ---------------------------------------------- | ------------------------------------------------ |
| 23  | phpMyAdmin — daftar tabel database             | Tampilkan semua 8 tabel di `db_pengajuan_barang` |
| 24  | phpMyAdmin — struktur tabel `pengajuan_barang` | Tampilkan semua kolom & tipe data                |
| 25  | phpMyAdmin — struktur tabel `users`            | Tampilkan semua kolom & tipe data                |
| 26  | Struktur folder proyek di VS Code              | File explorer VS Code dengan folder terbuka      |

---

## 🗒️ CATATAN PENTING UNTUK AI

1. **JANGAN menyebut sistem ini sebagai sistem "rental" atau "penyewaan"** — ini adalah **sistem pengajuan/pengadaan barang kantor**
2. **JANGAN menulis kode sumber (source code)** di Bab V — cukup jelaskan logika dan cara kerjanya
3. **Gunakan Bahasa Indonesia formal dan akademis** di seluruh isi buku
4. **Bab II harus paling panjang** — setiap sub-bab minimal 4 paragraf + kutipan referensi
5. **Setiap tabel pengujian di Bab VI** harus memiliki minimal 4-5 baris skenario
6. **Untuk screenshot**, tuliskan placeholder `[Screenshot X: Deskripsi]` jika gambar belum tersedia
7. **Target total minimal 75 halaman** — dengan struktur ini estimasi mencapai **±112 halaman**
8. **Gunakan format referensi konsisten**: Nama Belakang, Inisial Depan. (Tahun). _Judul Buku_. Penerbit.

---

_Dokumen ini dibuat sebagai panduan penulisan buku untuk Sistem Informasi Pengajuan Barang._
_Tanggal: Februari 2026_
