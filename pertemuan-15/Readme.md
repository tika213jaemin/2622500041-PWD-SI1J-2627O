# PWD – Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)

## Identitas Pengembangan

- Nama: Atikah Lutfiah Ramadhani Rahman
- NIM: 2622500041
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 15
- Topik: CRUD – DELETE melalui POST dan Persiapan UAS
- Direktori pengembangan: `pertemuan-15/`
- Baseline: Kode final P14

## Ruang Lingkup P15

Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel `tbl_kontak_2622500041` serta mengintegrasikan operasi CRUD.

1. Penambahan formulir Delete pada halaman READ.
2. Pengiriman permintaan penghapusan dengan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi *primary key*.
4. Eksekusi DELETE menggunakan MySQLi *Prepared Statement* dengan `WHERE id = ?`.
5. Penerapan PRG dan *flash message* berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan. Pengelolaan data lebih dari satu tabel tidak termasuk dalam P15.

## Catatan Tahapan Pengembangan

### Tahap A – Pendahuluan

- Posisi P15: Melanjutkan aplikasi P14 dengan menambahkan DELETE dan mengintegrasikan CRUD.
- Fokus: Penghapusan data melalui POST pada satu tabel.
- Status: Ruang lingkup telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P14

- Direktori sumber: `pertemuan-14/`
- Status aplikasi: [Dapat dijalankan/Tidak dapat dijalankan]
- Fitur READ: [Berhasil/Tidak berhasil]
- Fitur CREATE: [Berhasil/Tidak berhasil]
- Fitur UPDATE: [Berhasil/Tidak berhasil]
- Fitur DELETE: Belum tersedia pada baseline P14.

**Catatan hasil pemeriksaan:** [Isi hasil aktual]

**Status pemeriksaan:** [Berhasil/Belum berhasil]

**Catatan kendala:** [Isi kendala atau "Tidak ada"]

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan

**Lokasi proyek:** `C:\laragon\www\pwd\[direktori-proyek]\pertemuan-15\`

- `index.php`: [Tersedia/Tidak tersedia]
- `fungsi.php`: [Tersedia/Tidak tersedia]
- `koneksi.php`: [Tersedia/Tidak tersedia]
- `script.js`: [Tersedia/Tidak tersedia]
- `style.css`: [Tersedia/Tidak tersedia]
- `README.md`: [Tersedia/Tidak tersedia]
- `foto-profil.jpg`: [Tersedia/Tidak tersedia]
- Apache: [Berjalan/Tidak berjalan]
- MySQL: [Berjalan/Tidak berjalan]

**Alamat aplikasi:** `http://localhost/pwd/[direktori-proyek]/pertemuan-15/`

- Halaman utama: [Dapat diakses/Tidak dapat diakses]
- Profil dan navigasi: [Sesuai/Tidak sesuai]
- Data kontak: [Tampil/Tidak tampil]

**Status pemeriksaan:** [Berhasil/Belum berhasil]

**Catatan kendala:** [Isi kendala atau "Tidak ada"]

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2622500041` [sesuaikan dengan `koneksi.php`]
- Nama tabel: `tbl_kontak_2622500041`
- Primary key: `id` (`INT`)
- Kolom semester pada tabel: `semster` (mengikuti struktur yang dipakai sejak P14)
- `AUTO_INCREMENT`: [Ya/Tidak]
- Jumlah record: [Isi jumlah aktual]
- ID untuk pengujian: [Isi ID aktual]

**Status pemeriksaan:** [Berhasil/Belum berhasil]

**Catatan kendala:** [Isi kendala atau "Tidak ada"]

### Tahap C – Memahami Konsep dan Alur Operasi DELETE

- Operasi: DELETE berdasarkan primary key (`id`).
- Alur: Pilih Delete → konfirmasi → POST → validasi → eksekusi → simpan pesan → redirect.
- Pemrosesan: Validasi primary key dan MySQLi Prepared Statement.
- Penanganan hasil: PRG dan flash message berbasis session.
- Status: Alur operasi DELETE telah dipahami.

### D.1 Menambahkan Aksi DELETE

- Berkas: `index.php`
- Aksi yang diizinkan: `tambah`, `update`, dan `hapus`.
- Status: Selesai.

### D.2 Validasi Primary Key DELETE

- Variabel: `$idInput` dan `$idHapus`.
- Validasi: `FILTER_VALIDATE_INT` dengan minimum `1`.
- Status: Kode validasi telah ditambahkan.
- Pengujian fungsional: Dilakukan pada tahap G.

### E. Menjalankan Operasi DELETE

- Kueri: `DELETE FROM tbl_kontak_2622500041 WHERE id = ?`
- Pemrosesan: MySQLi Prepared Statement, parameter `$idHapus` bertipe integer.
- Pemeriksaan hasil: `mysqli_stmt_affected_rows()`.
- Penanganan hasil: Pesan keberhasilan atau kesalahan melalui session.
- Penutupan statement: `mysqli_stmt_close()`.
- Status: Kode DELETE telah ditambahkan.

### F. Menerapkan PRG dan Flash Message

- Pengalihan: `index.php#contact` setelah pemrosesan DELETE, diikuti `exit`.
- Pesan: Disimpan di session, ditampilkan satu kali, lalu dihapus.
- Status: Kode telah diterapkan.

### G. Menambahkan Formulir DELETE

- Berkas: `index.php` dan `style.css`.
- Formulir: POST dengan nilai `aksi` dan `id`.
- Konfirmasi: JavaScript `confirm()`.
- Tampilan: Tombol Edit dan Delete pada setiap record.

| Pengujian | Hasil yang diharapkan | Hasil aktual |
|---|---|---|
| Klik Delete lalu Cancel | Record tetap ada | [Berhasil/Belum] |
| Klik Delete lalu OK | Muncul "Data berhasil dihapus." | [Berhasil/Belum] |
| Periksa daftar data | Record terpilih tidak tampil | [Berhasil/Belum] |
| Muat ulang halaman | Record tetap tidak muncul | [Berhasil/Belum] |
| Kirim ID tidak valid | Muncul pesan ID tidak valid, data tidak berubah | [Berhasil/Belum] |
| CREATE setelah P15 | Data baru tersimpan | [Berhasil/Belum] |
| UPDATE setelah P15 | Perubahan tersimpan | [Berhasil/Belum] |

**Status:** [Selesai/Belum selesai]

### H. Persiapan UAS

- Ruang lingkup: Pengembangan aplikasi CRUD satu tabel.
- Materi: HTML, CSS, PHP, MySQLi, validasi, session, PRG, dan Git/GitHub.
- Durasi UAS: 100 menit.
- Lingkungan: Laragon dan localhost.
- Pengumpulan: Repositori GitHub dan LMS.
- Status: [Sudah diperiksa/Belum diperiksa]