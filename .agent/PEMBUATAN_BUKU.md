[BAGIAN AWAL BUKU]

Halaman Sampul (Cover)

Kata Pengantar

Daftar Isi

Daftar Tabel

Daftar Gambar

BAB I: PENDAHULUAN
1.1 Latar Belakang (Jelaskan secara makro soal digitalisasi perkantoran, lalu mikro ke masalah pengajuan/permintaan barang secara manual di perusahaan)
1.2 Rumusan Masalah
1.3 Tujuan Penulisan
1.4 Manfaat Penulisan (Bagi Akademisi & Praktisi Bisnis/Perkantoran)
1.5 Ruang Lingkup Penulisan
1.6 Sistematika Penulisan
1.7 Batasan Pengembangan Sistem

BAB II: LANDASAN TEORI (AI harus mengulas ini dengan sangat panjang & akademis)
2.1 Konsep Sistem Informasi & Transformasi Digital di Lingkungan Perkantoran
2.2 Sistem Informasi Berbasis Web & Arsitektur MVC (Model-View-Controller)
2.3 Konsep Basis Data Relasional (RDBMS) & MySQL
2.4 Konsep Role-Based Access Control (RBAC) — Pemohon, Approver, Admin
2.5 Konsep Autentikasi dan Manajemen Session (PHP Session & Password Hashing)
2.6 Konsep Manajemen Inventaris & Stok Barang
2.7 Konsep Alur Persetujuan (Approval Workflow) dalam Sistem Perkantoran
2.8 Konsep Audit Log dan Jejak Aktivitas Sistem
2.9 Konsep Notifikasi Real-time dalam Aplikasi Web
2.10 Konsep Keamanan Aplikasi Web (Mencegah SQL Injection, XSS, CSRF)
2.11 Arsitektur Aplikasi Pemrograman Web dengan PHP & PDO
2.12 Siklus Hidup Pengembangan Sistem (SDLC) - Model Waterfall
2.13 Pemodelan Sistem dengan UML (Use Case Diagram & ERD)
2.14 Konsep Frontend: HTML, CSS, dan Framework Bootstrap 5
2.15 Metode Pengujian Perangkat Lunak (Black Box Testing)
2.16 Konsep Web Server Lokal — Laragon & Apache
2.17 Mekanisme Komunikasi HTTP (GET & POST dalam PHP)
2.18 Prinsip Dasar UI/UX dalam Aplikasi Bisnis Internal
2.19 Konsep Sistem Pengadaan Barang Digital (E-Procurement) dalam Organisasi
2.20 Tinjauan Penelitian Terdahulu (State of the Art) — Jurnal Sistem Informasi Pengadaan/Inventaris

BAB III: ANALISIS KEBUTUHAN SISTEM
3.1 Analisis Sistem yang Sedang Berjalan (Proses Pengajuan Barang Secara Manual)
3.2 Analisis Permasalahan (Pain Points: Lambat, Tidak Terlacak, Rentan Kehilangan Dokumen)
3.3 Analisis Kebutuhan Fungsional (Fitur Detail per Role: Pemohon, Approver, Admin) - Pemohon: Mengajukan, melacak, merevisi pengajuan - Approver: Menyetujui, menolak, memberi catatan revisi - Admin: Kelola pengguna, stok, barang masuk/keluar, laporan
3.4 Analisis Kebutuhan Non-Fungsional (Kinerja, Keamanan, Kemudahan Penggunaan)
3.5 Analisis Pengguna & Karakteristik Aktor (3 Role: Pemohon, Approver, Admin)
3.6 Analisis Proses Bisnis (Alur dari Pengajuan → Review → Disetujui/Ditolak/Revisi → Selesai)
3.7 Analisis Kelayakan Sistem (Teknis, Operasional, Ekonomi)

BAB IV: PERANCANGAN SISTEM
4.1 Gambaran Umum Perancangan Sistem
4.2 Perancangan Arsitektur Sistem (Topologi MVC dan URL Routing)
4.3 Perancangan Basis Data
4.3.1 Entity Relationship Diagram (ERD) — 7 Tabel: users, stok_barang, pengajuan_barang, pengajuan_history, barang_masuk, barang_keluar, notifikasi, audit_log
4.3.2 Struktur Tabel / Kamus Data (Uraian kolom setiap tabel)
4.4 Pemodelan UML dan Skenario Sistem
4.4.1 Use Case Diagram (3 Aktor: Pemohon, Approver, Admin)
4.4.2 Tabel Skenario Use Case (Minimal 7 Skenario Fitur Utama): - Login/Logout - Buat Pengajuan Barang - Setujui/Tolak Pengajuan - Cek Notifikasi - Kelola Stok Barang (Admin) - Input Barang Masuk (Admin) - Input Barang Keluar (Admin)
4.5 Perancangan Antarmuka (Wireframe / Mockup setiap halaman utama)
4.6 Perancangan Alur Proses Sistem (Flowchart Alur Pengajuan & Approval)

BAB V: IMPLEMENTASI SISTEM (Tanpa Source Code, hanya penjelasan logika & tampilan)
5.1 Lingkungan Pengembangan Sistem (Software: Laragon, PHP 8, MySQL; Hardware: Laptop Minimal)
5.2 Struktur Folder dan Modularitas Aplikasi (MVC: Folder controllers/, models/, views/, config/)
5.3 Implementasi Basis Data (Koneksi PDO, Relasi Antar Tabel, Foreign Key)
5.4 Implementasi Antarmuka & Fitur Utama (Jelaskan UI dan cara kerjanya dengan screenshot)
5.4.1 Autentikasi: Halaman Login & Logout dengan Session PHP
5.4.2 Dashboard: Statistik pengajuan, grafik kategori, grafik bulanan, peringatan stok rendah
5.4.3 Modul Pengajuan Barang (Pemohon): Buat, Lihat Detail, Lacak Status, Revisi
5.4.4 Modul Persetujuan Pengajuan (Approver): Review, Setujui, Tolak, Beri Catatan Revisi
5.4.5 Modul Manajemen Stok Barang (Admin): CRUD Stok, Peringatan Stok Minimum
5.4.6 Modul Barang Masuk & Barang Keluar (Admin): Input, Approve, Rekap Pergerakan Barang
5.4.7 Modul Notifikasi: Pemberitahuan Real-time Status Pengajuan
5.4.8 Modul Manajemen Pengguna (Admin): CRUD User & Pengelolaan Role

BAB VI: PENGUJIAN SISTEM
6.1 Tujuan dan Pendekatan Pengujian
6.2 Metode Pengujian (Black Box Testing)
6.3 Skenario dan Hasil Pengujian (Sajikan dalam bentuk tabel per fitur)
6.3.1 Tabel Pengujian Fitur Login & Logout
6.3.2 Tabel Pengujian Fitur Buat Pengajuan Barang
6.3.3 Tabel Pengujian Fitur Persetujuan & Penolakan
6.3.4 Tabel Pengujian Fitur Revisi Pengajuan
6.3.5 Tabel Pengujian Fitur Manajemen Stok Barang
6.3.6 Tabel Pengujian Fitur Barang Masuk dan Barang Keluar
6.3.7 Tabel Pengujian Fitur Notifikasi
6.3.8 Tabel Pengujian Manajemen Pengguna (Admin)
6.3.9 Dokumentasi Temuan Bug dan Tindakan Perbaikan (Tabel Bug)
6.4 Evaluasi Hasil Pengujian

BAB VII: KEAMANAN DAN PEMELIHARAAN SISTEM
7.1 Analisis Keamanan Sistem — Pendekatan Berlapis
7.2 Pengamanan Autentikasi dan Enkripsi Kredensial (bcrypt/password_hash)
7.3 Proteksi Hak Akses Berlapis (Session Check & RBAC per Role)
7.4 Validasi Input dan Sanitasi Data (Mencegah SQL Injection via PDO Prepared Statement, Anti XSS)
7.5 Audit Log sebagai Mekanisme Jejak Aktivitas Pengguna
7.6 Strategi Pemeliharaan dan Backup Database
7.7 Rencana Pengembangan Lanjutan (Notifikasi Email, Integrasi ERP, Ekspor PDF Laporan)
7.8 Pertanyaan Evaluasi dan Diskusi Studi Kasus (5 Pertanyaan Analisis)

BAB VIII: PENUTUP
8.1 Kesimpulan
8.2 Keterbatasan Sistem
8.3 Saran Pengembangan

[BAGIAN AKHIR BUKU]

Daftar Pustaka

Glosarium (Kamus Istilah)

Profil Penulis

Indeks

Lampiran

📚 DAFTAR PUSTAKA YANG WAJIB DIMASUKKAN
Bilang ke AI untuk menggunakan literatur akademik ini sebagai referensi di Bab 2:

Pressman, R. S. (2015). Software Engineering: A Practitioner's Approach. McGraw-Hill Education. (Untuk SDLC & Pengujian).

Jogiyanto, H.M. (2017). Analisis dan Desain Sistem Informasi. ANDI Offset. (Untuk Analisis Kebutuhan & Proses Bisnis).

Kadir, A. (2018). Dasar Pemrograman Web Dinamis Menggunakan PHP. ANDI Offset. (Untuk teori Web, PHP, MySQL).

Rosa A.S., & Shalahuddin, M. (2018). Rekayasa Perangkat Lunak Terstruktur dan Berorientasi Objek. Informatika Bandung. (Untuk Teori UML, Use Case, ERD).

Nielsen, J. (1994). Usability Engineering. Academic Press. (Untuk landasan teori UI/UX).

(Suruh AI untuk menambahkan 2-3 judul Jurnal Nasional yang relevan tentang Sistem Informasi Pengadaan Barang / E-Procurement untuk bagian 2.20 Penelitian Terdahulu)

📑 DAFTAR LAMPIRAN (Untuk Menyumbang 25+ Halaman)
LAMPIRAN A: Buku Panduan Pengguna (User Manual) & Antarmuka
(Isinya 15-20 Screenshot aplikasi dari segala sisi per role.
Panduan untuk Pemohon: Login, Dashboard, Buat Pengajuan, Lacak Status, Notifikasi
Panduan untuk Approver: Dashboard, Review Pengajuan, Setujui/Tolak/Revisi
Panduan untuk Admin: Dashboard, Kelola Stok, Input Barang Masuk/Keluar, Kelola User
Tiap 1 gambar diberi penjelasan cara pakainya. 1 Gambar ≈ 1 Halaman)

LAMPIRAN B: Kamus Data Lengkap (Data Dictionary)
(Tabel rincian database dengan kolom: Nama Field, Tipe, Panjang, Keterangan.
Tabel yang dicakup: users, stok_barang, pengajuan_barang, pengajuan_history, barang_masuk, barang_keluar, notifikasi, audit_log. Buat renggang.)

LAMPIRAN C: Tautan Repositori Kode Program (GitHub / GitLab)

LAMPIRAN D: Contoh Form Pengajuan Barang Manual (Sebagai Perbandingan Sistem Lama)
(Gambar/scan form kertas pengajuan manual untuk diperbandingkan dengan sistem baru)

📊 ESTIMASI JUMLAH HALAMAN

- Halaman awal (Cover, Kata Pengantar, Daftar Isi, dst): ±5 halaman
- BAB I Pendahuluan (7 Sub-bab, narasi panjang): ±8 halaman
- BAB II Landasan Teori (20 Sub-bab, sangat panjang & akademis): ±25 halaman
- BAB III Analisis Kebutuhan (7 Sub-bab + tabel kebutuhan fungsional): ±8 halaman
- BAB IV Perancangan Sistem (ERD, Use Case, Wireframe, Flowchart): ±10 halaman
- BAB V Implementasi (8 Sub-bab dengan screenshot setiap fitur): ±10 halaman
- BAB VI Pengujian (9 Tabel Pengujian Lengkap): ±8 halaman
- BAB VII Keamanan & Pemeliharaan (8 Sub-bab): ±6 halaman
- BAB VIII Penutup: ±3 halaman
- Bagian Akhir (Daftar Pustaka, Glosarium, Profil Penulis): ±4 halaman
- LAMPIRAN A (User Manual 15-20 screenshot): ±18 halaman
- LAMPIRAN B (Kamus Data 8 tabel): ±5 halaman
- LAMPIRAN C & D: ±2 halaman
  TOTAL ESTIMASI: ±112 halaman ✅ (Jauh melebihi minimal 75 halaman)

⚠️ KONTEKS PROYEK YANG BENAR (Untuk Diberikan ke AI)

- Nama Sistem: Sistem Informasi Pengajuan Barang
- Teknologi: PHP 8 (Native MVC), MySQL, Bootstrap 5, PDO, Chart.js
- Web Server Lokal: Laragon (Apache)
- Pola Arsitektur: MVC (Model-View-Controller) dengan URL Router berbasis ?url=
- 3 Role Pengguna: Pemohon (mengajukan), Approver (menyetujui), Admin (kelola semua)
- 8 Tabel Database: users, stok_barang, pengajuan_barang, pengajuan_history, barang_masuk, barang_keluar, notifikasi, audit_log
- Fitur Keamanan: bcrypt password hash, PHP Session, PDO Prepared Statement, Audit Log
- BUKAN sistem rental/penyewaan. Ini adalah sistem pengadaan/pengajuan barang kantor internal.
