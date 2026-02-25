# LAMPIRAN B: KAMUS DATA LENGKAP (DATA DICTIONARY)

## Narasi Pengantar

Kamus data atau _Data Dictionary_ merupakan katalog terstruktur yang mendefinisikan seluruh elemen data yang digunakan dalam Sistem Informasi Pengajuan Barang. Dokumentasi ini berfungsi sebagai referensi teknis yang menjelaskan karakteristik setiap tabel dalam basis data `db_pengajuan_barang`, termasuk tipe data, batasan (_constraint_), serta peran fungsi masing-masing kolom.

Penggunaan kamus data sangat krusial dalam fase perancangan sistem dan pemeliharaan jangka panjang, karena memastikan konsistensi pemahaman antara pengembang, administrator basis data, dan sistem analis. Struktur tabel berikut disusun secara detail untuk mencakup seluruh entitas mulai dari manajemen pengguna (_Role-Based Access Control_), katalog inventaris, hingga mekanisme audit log.

---

## B.1 Tabel: users

Tabel ini berfungsi untuk menyimpan profil data seluruh pengguna sistem, kredensial keamanan (password yang telah di-hash), serta klasifikasi hak akses (_role_).

| No  | Nama Field | Tipe Data | Panjang | Keterangan                                                       |
| :-: | :--------- | :-------- | :-----: | :--------------------------------------------------------------- |
|  1  | id         | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik setiap pengguna. |
|  2  | username   | VARCHAR   |   50    | **Unique Key**. Nama pengguna untuk autentikasi login.           |
|  3  | password   | VARCHAR   |   255   | Kredensial keamanan. Disimpan dalam format hash _bcrypt_.        |
|  4  | name       | VARCHAR   |   100   | Nama lengkap asli dari pemilik akun.                             |
|  5  | email      | VARCHAR   |   100   | Alamat surel aktif pengguna untuk komunikasi.                    |
|  6  | divisi     | VARCHAR   |   100   | Departemen atau bagian asal pengguna dalam organisasi.           |
|  7  | role       | ENUM      |    -    | Penentu level hak akses: 'pemohon', 'approver', 'admin'.         |
|  8  | created_at | TIMESTAMP |    -    | Jejak waktu penciptaan data akun.                                |
|  9  | updated_at | TIMESTAMP |    -    | Jejak waktu terakhir kali data pengguna diperbarui.              |

---

## B.2 Tabel: stok_barang

Tabel ini bertindak sebagai katalog pusat dan manajemen inventaris yang menyimpan informasi ketersediaan barang kantor.

| No  | Nama Field   | Tipe Data | Panjang | Keterangan                                                          |
| :-: | :----------- | :-------- | :-----: | :------------------------------------------------------------------ |
|  1  | id           | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik setiap item barang. |
|  2  | nama_barang  | VARCHAR   |   200   | Nama komersial atau deskripsi singkat barang.                       |
|  3  | kategori     | VARCHAR   |   50    | Pengelompokan barang (misal: 'Elektronik', 'Furniture', 'ATK').     |
|  4  | spesifikasi  | TEXT      |    -    | Detail teknis, merk, atau informasi spesifik lainnya.               |
|  5  | stok         | INT       |   11    | Jumlah unit barang yang saat ini tersedia secara fisik di gudang.   |
|  6  | stok_minimum | INT       |   11    | Ambang batas ketersediaan barang untuk memicu peringatan restok.    |
|  7  | satuan       | VARCHAR   |   20    | Tipe unit penghitungan (misal: 'Unit', 'Rim', 'Box', 'Pcs').        |
|  8  | created_at   | TIMESTAMP |    -    | Jejak waktu barang dimasukkan ke dalam katalog.                     |
|  9  | updated_at   | TIMESTAMP |    -    | Jejak waktu sinkronisasi stok terakhir.                             |

---

## B.3 Tabel: pengajuan_barang

Tabel sentral yang menyimpan data formulir pengajuan, alur persetujuan, dan transaksi permintaan barang.

| No  | Nama Field        | Tipe Data | Panjang | Keterangan                                                                |
| :-: | :---------------- | :-------- | :-----: | :------------------------------------------------------------------------ |
|  1  | id                | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik setiap pengajuan.         |
|  2  | user_id           | INT       |   11    | **Foreign Key** ke `users.id`. Pengguna yang mengajukan permintaan.       |
|  3  | stok_barang_id    | INT       |   11    | **Foreign Key** ke `stok_barang.id`. Hubungan ke katalog barang existing. |
|  4  | nama_barang       | VARCHAR   |   200   | Nama barang yang diminta (diambil dari katalog atau manual).              |
|  5  | kategori          | VARCHAR   |   50    | Klasifikasi jenis barang yang diajukan.                                   |
|  6  | jumlah            | INT       |   11    | Kuantitas unit barang yang dibutuhkan.                                    |
|  7  | spesifikasi       | TEXT      |    -    | Deskripsi teknis detail dari kebutuhan barang pemohon.                    |
|  8  | alasan_pengajuan  | TEXT      |    -    | Dasar keperluan atau justifikasi dari permintaan barang.                  |
|  9  | tanggal_kebutuhan | DATE      |    -    | Target estimasi kapan barang harus tersedia/diberikan.                    |
| 10  | gambar_barang     | VARCHAR   |   255   | Path atau nama file foto penunjang barang.                                |
| 11  | dokumen_pendukung | VARCHAR   |   255   | Path file dokumen tambahan (seperti penawaran/surat dinas).               |
| 12  | status            | ENUM      |    -    | Status workflow: 'diajukan', 'disetujui', 'ditolak', 'revisi'.            |
| 13  | approved_by       | INT       |   11    | **Foreign Key** ke `users.id`. Pihak yang memvalidasi pengajuan.          |
| 14  | approved_at       | TIMESTAMP |    -    | Jejak waktu persetujuan diberikan oleh approver.                          |
| 15  | rejection_reason  | TEXT      |    -    | Alasan mengapa pengajuan tidak diterima.                                  |
| 16  | revision_note     | TEXT      |    -    | Catatan instruksi perbaikan untuk status 'revisi'.                        |
| 17  | created_at        | TIMESTAMP |    -    | Tanggal dan waktu formulir pengajuan disubmit.                            |
| 18  | updated_at        | TIMESTAMP |    -    | Waktu terakhir kali integritas data pengajuan diubah.                     |

---

## B.4 Tabel: pengajuan_history

Tabel ini mencatat seluruh riwayat perubahan status dokumen pengajuan (Audit Trail) untuk transparansi proses.

| No  | Nama Field   | Tipe Data | Panjang | Keterangan                                                      |
| :-: | :----------- | :-------- | :-----: | :-------------------------------------------------------------- |
|  1  | id           | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik log history.    |
|  2  | pengajuan_id | INT       |   11    | **Foreign Key** ke `pengajuan_barang.id`. Dokumen yang dilacak. |
|  3  | status       | VARCHAR   |   50    | Nama status pada saat perubahan tersebut terjadi.               |
|  4  | action_by    | INT       |   11    | **Foreign Key** ke `users.id`. Pelaku perubahan status.         |
|  5  | notes        | TEXT      |    -    | Komentar tambahan dari pelaku aksi terkait perubahan status.    |
|  6  | created_at   | TIMESTAMP |    -    | Waktu kronologis pencatatan perubahan status.                   |

---

## B.5 Tabel: barang_masuk

Tabel pelacakan logistik untuk mencatat barang yang masuk ke sistem inventaris, baik dari pengadaan maupun retur.

| No  | Nama Field       | Tipe Data | Panjang | Keterangan                                                            |
| :-: | :--------------- | :-------- | :-----: | :-------------------------------------------------------------------- |
|  1  | id               | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik log barang masuk.     |
|  2  | pengajuan_id     | INT       |   11    | **Foreign Key** ke `pengajuan_barang.id`. Relevansi dengan pengajuan. |
|  3  | user_id          | INT       |   11    | **Foreign Key** ke `users.id`. Staf yang melakukan input data.        |
|  4  | nama_barang      | VARCHAR   |   200   | Deskripsi barang yang diterima fisiknya.                              |
|  5  | kategori         | VARCHAR   |   50    | Jenis barang yang masuk.                                              |
|  6  | jumlah           | INT       |   11    | Kuantitas barang yang diterima.                                       |
|  7  | tanggal_masuk    | DATE      |    -    | Tanggal fisik barang tiba atau dicatat.                               |
|  8  | keterangan       | TEXT      |    -    | Catatan tambahan kondisi barang atau sumber kedatangan.               |
|  9  | bukti_file       | VARCHAR   |   255   | Lampiran foto nota, surat jalan, atau bukti fisik serah terima.       |
| 10  | status           | ENUM      |    -    | Status verifikasi: 'pending', 'approved', 'rejected'.                 |
| 11  | approved_by      | INT       |   11    | **Foreign Key** ke `users.id`. Verifikator keabsahan stok masuk.      |
| 12  | approved_at      | TIMESTAMP |    -    | Waktu verifikasi penyertaan stok ke sistem.                           |
| 13  | rejection_reason | TEXT      |    -    | Alasan penolakan jika input data tidak sesuai.                        |
| 14  | created_at       | TIMESTAMP |    -    | Waktu data entri dibuat di sistem.                                    |

---

## B.6 Tabel: barang_keluar

Tabel pencatatan pergerakan stok barang dari gudang ke pemohon atau untuk kebutuhan operasional lainnya.

| No  | Nama Field      | Tipe Data | Panjang | Keterangan                                                         |
| :-: | :-------------- | :-------- | :-----: | :----------------------------------------------------------------- |
|  1  | id              | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik log barang keluar. |
|  2  | barang_masuk_id | INT       |   11    | **Foreign Key** ke `barang_masuk.id`. Referensi asal barang.       |
|  3  | stok_barang_id  | INT       |   11    | **Foreign Key** ke `stok_barang.id`. Pengurangan pada stok pusat.  |
|  4  | user_id         | INT       |   11    | **Foreign Key** ke `users.id`. Admin yang memproses pengeluaran.   |
|  5  | nama_barang     | VARCHAR   |   200   | Identitas barang yang dikeluarkan.                                 |
|  6  | kategori        | VARCHAR   |   50    | Klasifikasi barang yang keluar.                                    |
|  7  | jumlah          | INT       |   11    | Kuantitas barang yang dikurangi dari stok.                         |
|  8  | tanggal_keluar  | DATE      |    -    | Tanggal serah terima barang ke pemohon.                            |
|  9  | keterangan      | TEXT      |    -    | Catatan detail pengiriman atau penyerahan barang.                  |
| 10  | bukti_file      | VARCHAR   |   255   | Lampiran foto bukti serah terima (BAST).                           |
| 11  | status          | ENUM      |    -    | Status operasional pengeluaran barang.                             |
| 12  | approved_by     | INT       |   11    | **Foreign Key** ke `users.id`. Otorisator pengeluaran barang.      |
| 13  | approved_at     | TIMESTAMP |    -    | Waktu sah pengeluaran stok dari gudang.                            |
| 14  | created_at      | TIMESTAMP |    -    | Waktu pencatatan data dilakukan.                                   |

---

## B.7 Tabel: notifikasi

Tabel penyedia layanan informasi (_alert system_) kepada pengguna terkait perkembangan status pengajuan maupun sistem.

| No  | Nama Field   | Tipe Data | Panjang | Keterangan                                                         |
| :-: | :----------- | :-------- | :-----: | :----------------------------------------------------------------- |
|  1  | id           | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik pesan notifikasi.  |
|  2  | user_id      | INT       |   11    | **Foreign Key** ke `users.id`. Penerima notifikasi.                |
|  3  | pengajuan_id | INT       |   11    | **Foreign Key** ke `pengajuan_barang.id`. Referensi konteks pesan. |
|  4  | title        | VARCHAR   |   200   | Judul atau subjek pemberitahuan.                                   |
|  5  | message      | TEXT      |    -    | Isi pesan informasi secara lengkap.                                |
|  6  | type         | ENUM      |    -    | Kategori visual: 'info', 'success', 'warning', 'danger'.           |
|  7  | is_read      | TINYINT   |    1    | Status keterbacaan (0: Belum Dibaca, 1: Sudah Dibaca).             |
|  8  | created_at   | TIMESTAMP |    -    | Waktu dikirimkannya notifikasi ke akun pengguna.                   |

---

## B.8 Tabel: audit_log

Tabel krusial untuk aspek keamanan dan forensik digital, mencatat seluruh aktivitas signifikan pengguna di dalam sistem.

| No  | Nama Field | Tipe Data | Panjang | Keterangan                                                          |
| :-: | :--------- | :-------- | :-----: | :------------------------------------------------------------------ |
|  1  | id         | INT       |   11    | **Primary Key**, Auto Increment. Identitas unik setiap baris log.   |
|  2  | user_id    | INT       |   11    | **Foreign Key** ke `users.id`. Pelaku yang melakukan tindakan.      |
|  3  | action     | VARCHAR   |   100   | Jenis aksi yang dilakukan (misal: 'LOGIN', 'CREATE', 'UPDATE').     |
|  4  | table_name | VARCHAR   |   50    | Nama tabel yang terkena perubahan data.                             |
|  5  | record_id  | INT       |   11    | ID spesifik dari baris data yang dimanipulasi.                      |
|  6  | old_value  | TEXT      |    -    | Nilai data sebelum dilakukan pembaruan (format JSON/Serialization). |
|  7  | new_value  | TEXT      |    -    | Nilai data setelah dilakukan pembaruan (format JSON/Serialization). |
|  8  | ip_address | VARCHAR   |   45    | Alamat IP perangkat pengakses sistem.                               |
|  9  | user_agent | TEXT      |    -    | Informasi browser dan sistem operasi yang digunakan pelaku.         |
| 10  | created_at | TIMESTAMP |    -    | Waktu persis saat tindakan keamanan tersebut tercatat.              |

---

**Catatan Teknis:**
Seluruh tabel menggunakan _Engine_ InnoDB dengan _Collation_ utf8mb4_general_ci untuk mendukung integritas relasional melalui _Foreign Keys_ and karakter teks yang luas. Kamus data ini harus selaras dengan implementasi skema pada file `db_pengajuan_barang.sql`.
