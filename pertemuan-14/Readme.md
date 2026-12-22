# PWD – Pertemuan 14 (UPDATE II) 
 
## Identitas Pengembangan 
 - Mata kuliah: Pemrograman Web Dasar - Pertemuan: 14 - Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data - Direktori pengembangan: `pertemuan-14/` - Baseline: Kode final P13 
 
## Ruang Lingkup P14 
 
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan 
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_nim`. 
 
Ruang lingkup pengembangan meliputi: 
 
1. Pemrosesan formulir edit menggunakan metode POST. 
2. Validasi primary key dan data masukan di sisi peladen. 
3. Normalisasi masukan sebelum penyimpanan. 
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement. 
5. Penerapan PRG dan flash message berbasis session. 
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil. 
7. Pengujian UPDATE dan verifikasi hasil melalui READ. 
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub. 
 
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan 
P14. 
 
## Catatan Tahapan Pengembangan 
 
**Tahap A – Pendahuluan** 
 - Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13. - Fokus pengembangan: Validasi dan penyimpanan perubahan data. - Status: Ruang lingkup pengembangan telah dipahami. - Perubahan kode: Belum dilakukan pada tahap ini. 

 ## B.1 Pemeriksaan Artefak P13 
 - Direktori sumber: `pertemuan-13/` - Status aplikasi: Dapat dijalankan - Tampilan profil dan navigasi: Berfungsi - Fitur READ: Data berhasil ditampilkan - Formulir edit: Data record berhasil ditampilkan - Fitur CREATE: Berhasil
 
**Status pemeriksaan:** Berhasil 
 
**Catatan kendala:**tidak ada

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan 
 
**Lokasi direktori proyek:** 
 
`C: \laragon \www\pwd\[direktori-proyek] \pertemuan-14\` 
 
**Hasil pemeriksaan struktur direktori:** 
 - `index.php`: Tersedia - `fungsi.php`: Tersedia - `koneksi.php`: Tersedia- `script.js`: Tersedia - `style.css`: Tersedia - `README.md`: Tersedia - `database p13.sql`: Tersedia
  `img/` dan berkas `foto-profil.jpg`: Tersedia
 
**Hasil pemeriksaan layanan:** 
 - Apache: Berjalan- MySQL: Berjalan

**Alamat aplikasi P14:** 
 
`http://localhost/pwd/[direktori-proyek]/pertemuan-14/` 
 
**Hasil pengujian aplikasi:** 
 - Halaman utama: Dapat diakses - Tampilan profil dan navigasi: Sesuai - Penyajian data kontak: Data berhasil ditampilkan
**Catatan hasil pemeriksaan:** 
berhasil
 
**Status pemeriksaan:** Berhasil
 
**Catatan kendala:** tidak ada

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

**Hasil pemeriksaan basis data dan tabel kontak:**

Nama basis data: db_pwd_2622500041

Nama tabel: tbl_kontak_2622500041

Atribut primary key: id

Tipe data id: INT

AUTO_INCREMENT: Ya

Jumlah record saat pemeriksaan: [Isi jumlah aktual]

Record yang tersedia untuk pengujian: ID 1, 2, 3, 4, dan 5 (terlihat pada tampilan phpMyAdmin).

Hasil pemeriksaan:

Basis data tersedia: Ya

Tabel kontak tersedia: Ya

Struktur atribut sesuai: Perlu diperiksa melalui tab Structure

Primary key dan AUTO_INCREMENT sesuai: Perlu diperiksa melalui tab Structure

Record kontak tersedia: Ya

**Catatan hasil pemeriksaan:**
Berdasarkan pemeriksaan melalui phpMyAdmin, basis data db_pwd_2622500041 dan tabel tbl_kontak_2622500041 sudah tersedia. Data kontak yang tersimpan juga sudah dapat ditampilkan melalui tab Browse. Beberapa data yang terlihat memiliki atribut ID, nama, email, semester, dan tanggal.

**Status pemeriksaan:** Berhasil

**Catatan kendala:** Tidak ada.

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

**Materi yang telah dipelajari:**

1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post-Redirect-Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

**Hasil pemahaman:**

Pada pertemuan 14, saya mempelajari proses pengubahan data kontak yang sebelumnya sudah tersimpan di dalam basis data. Proses UPDATE dilakukan dengan mengirimkan data dari formulir edit menggunakan metode POST. Setelah data diterima, sistem melakukan pemeriksaan metode permintaan, aksi formulir, serta validasi primary key untuk memastikan data yang akan diubah benar-benar tersedia.

Selanjutnya, data masukan dinormalisasi dan divalidasi sebelum diproses menggunakan MySQLi Prepared Statement. Setelah perubahan berhasil disimpan, aplikasi menggunakan pola Post-Redirect-Get (PRG) dan flash message untuk memberikan informasi hasil proses kepada pengguna. Session digunakan untuk mempertahankan nilai masukan apabila terjadi kesalahan. Terakhir, perubahan data diperiksa kembali melalui operasi READ untuk memastikan data sudah berhasil diperbarui.

**Status pembelajaran:** Selesai

**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.
## D.1 Pemeriksaan Struktur Formulir Edit

**Berkas yang diperiksa:** `index.php`

- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Ditemukan
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia

**Hasil pemeriksaan aktual:**

Berdasarkan pemeriksaan pada halaman aplikasi, struktur formulir pada mode tambah dan edit sudah tersedia. Formulir menggunakan metode POST dengan tujuan pengiriman ke `index.php`. Pada mode edit, data kontak yang sebelumnya tersimpan dapat ditampilkan kembali sebagai nilai awal formulir. Tombol Kirim dan Batal juga masih tersedia pada formulir.

**Status pemeriksaan:** Selesai
## D.2 Mengaktifkan Pengiriman Formulir Edit

- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus

**Hasil pemeriksaan aktual:**

Atribut `onsubmit="return false;"` pada elemen formulir sudah dihapus agar formulir edit dapat mengirimkan data menggunakan metode POST. Dengan perubahan ini, formulir sudah disiapkan untuk proses pengiriman data edit ke `index.php`.

**Status:** Selesai

**Catatan:** Pengiriman formulir edit sudah diaktifkan. Informasi aksi dan primary key akan ditambahkan pada tahap berikutnya.
## D.3 Menambahkan Aksi Formulir dan Primary Key

- **Berkas:** `index.php`
- **Lokasi penambahan:** Setelah elemen pembuka `<form>` dan sebelum `form-feedback`.
- **Input tersembunyi `aksi`:** Sudah ditambahkan.
- **Input tersembunyi `id` pada mode edit:** Sudah ditambahkan.

**Hasil pemeriksaan formulir edit:**

- Nilai `aksi`: `update`
- Nilai `id`: Sesuai dengan ID record yang dipilih untuk diedit.

**Hasil pemeriksaan formulir tambah:**

- Nilai `aksi`: `tambah`

**Status:** Selesai.

**Catatan kendala:** Tidak ada.
## D.4 Memisahkan Tombol Formulir Tambah dan Edit

**Hasil pemeriksaan formulir tambah:**

- Tombol Kirim: Ditampilkan.
- Tombol Batal: Ditampilkan.

**Hasil pemeriksaan formulir edit:**

- Tombol Simpan Perubahan: Ditampilkan.
- Tautan Batal: Ditampilkan.
- Tujuan tautan Batal: Sesuai, kembali ke halaman utama bagian formulir kontak.

**Hasil pemeriksaan record tidak ditemukan:**

- Tombol pengiriman formulir: Tidak ditampilkan.

**Catatan hasil pengujian:**

Pemisahan tombol formulir tambah dan edit dilakukan berdasarkan kondisi data kontak. Pada formulir tambah ditampilkan tombol Kirim dan Batal. Pada formulir edit ditampilkan tombol Simpan Perubahan dan tautan Batal. Apabila record tidak ditemukan, tombol pengiriman formulir tidak ditampilkan.

**Status:** Selesai

**Catatan kendala:** Tidak ada.
## E.1 Pemeriksaan Metode Permintaan 
 - Berkas: `index.php` - Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"` - Kondisi pemeriksaan: Tetap tersedia
 - Posisi pemeriksaan: Sebelum pemrosesan data formulir. 
 
**Hasil pemeriksaan aktual:** 
 Pemeriksaan metode permintaan sudah ditambahkan pada bagian pemrosesan formulir menggunakan $_SERVER["REQUEST_METHOD"]. Dengan pemeriksaan tersebut, kode pemrosesan formulir dijalankan ketika halaman menerima permintaan menggunakan metode POST.

Posisi pemeriksaan: Sebelum proses pengambilan dan validasi data formulir.
 
**Status:** Selesai
# E.2 Pemeriksaan Aksi Formulir 
 - Berkas: `index.php` - Variabel aksi: `$aksiForm` - Nilai yang diizinkan: `tambah` dan `update` - Pemeriksaan menggunakan: `in_array()` - Penanganan aksi tidak valid: Session, redirect, dan `exit`. 
 
**Hasil pemeriksaan aktual:** 
 Valid
 
**Status:** Selesai
 
**Catatan kendala:**  tidak ada
## E.3 Validasi Primary Key 
 - Berkas: `index.php` - Variabel masukan: `$idInput` - Variabel hasil validasi: `$idUpdate` - Sumber nilai: `$_POST["id"]` - Fungsi validasi: `FILTER_VALIDATE_INT` - Batas minimum: `1` - Penanganan primary key tidak valid: Session, redirect, dan `exit`. 
 
**Hasil pemeriksaan aktual:** 
 Selesai
 
**Status:** Selesai

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid 
 
**Hasil pemeriksaan kode:** 
 - Aksi formulir tidak valid: Ditangani - Primary key tidak valid: Ditangani - Pesan kesalahan disimpan melalui session: Ya - Redirect dilakukan: Ya - Pemrosesan dihentikan menggunakan `exit`: Ya - Urutan pemeriksaan: Sesuai 
 
**Catatan hasil pemeriksaan:** 
 Selesai
 
**Status:** Selesai
 
**Catatan kendala:** 
 "Tidak ada"

 ## F.1 Pengambilan Data Masukan Formulir 
 - Berkas: `index.php` - Sumber data: `$_POST` - Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan. - Data checkbox: `minat` - Pemeriksaan tipe data: `is_string()` dan `is_array()` - Pembatasan pilihan checkbox: `HTML` dan `CSS` - Penghapusan pilihan ganda: `array_unique()` 
 
**Hasil pemeriksaan aktual:** 
 Pemeriksaan pengambilan kode elemen formulir $_POST diperiksa menggunakan is_string(), data tersebut berhasil
 
**Status:** Selesai
 
**Catatan kendala:** 
Tidak ada
## F.2 Normalisasi Data Masukan 
 - Normalisasi teks: `trim()` - Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS` - Penghapusan duplikasi: `array_unique()` - Penyusunan ulang indeks: `array_values()` 
 
**Hasil pemeriksaan aktual:** 
 Selesai
 
**Status:** Selesai 
 
**Catatan kendala:** 
Tidak ada
## F.3 Validasi Data Masukan 
 
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis 
pesan, minat, program studi, dan pesan. 
 
**Hasil pemeriksaan aktual:** 
 - Nama: Atikah Lutfiah Ramadhani Rahman- Email: 2622500041@mahasiswa.atmaluhur.ac.id - Semester: Sesuai
 ggal: Sesuai - Jenis pesan: Sesuai - Minat: Sesuai - Program studi: Sesuai- Pesan: Sesuai
 
**Status:** Selesai
 
**Catatan kendala:** 
Tidak ada
## F.4 Penyusunan Nilai Masukan 
 - Nama larik: `$oldInput` - Jumlah elemen: 8 - Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan. 
 
**Hasil pemeriksaan aktual:** 
kelengkapan elemen larik `$oldInput`.
 
**Status:** Selesai
 
**Catatan kendala:** 
Tidak ada
## F.5 Penanganan Kesalahan Validasi - 
Pemeriksaan kesalahan: `count($errors) > 0` - 
Session pesan kesalahan: `$_SESSION["form_errors"]` - 
Session nilai masukan: `$_SESSION["old_input"]` - 
Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])` - 
Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan. 
**Hasil pemeriksaan aktual:** 
Tidak ada
**Status:** Selesai 
**Catatan kendala:** 
Tidak ada
## G.1 Pemeriksaan Keberadaan Record 
 - Berkas: `index.php` - Variabel kueri: `$sqlCek` - Tabel: `tbl_kontak_nim` - Kondisi pencarian: `WHERE id = ?` - Variabel statement: `$stmtCek` - Variabel hasil pemeriksaan: `$recordAda` - Parameter: `$idUpdate` 
- Tipe parameter: `i` 
 
**Hasil pemeriksaan aktual:** 
 Done 
**Status:** Selesai
**Catatan kendala:** 
Tidak ada
## G.2 Penyusunan Kueri UPDATE
Nama tabel: tbl_kontak_2622500041
Variabel kueri: $sqlUpdate
Jumlah atribut yang diperbarui: 8
Kondisi record: WHERE id = ?
Penggabungan pilihan minat: implode(", ", $minatValid)

Hasil pemeriksaan aktual:

Kueri memperbarui delapan atribut pada satu tabel. Kolom semester memakai nama semster sesuai struktur tabel.

Status: Selesai

## G.3 Persiapan Kueri UPDATE
Fungsi: mysqli_prepare()
Koneksi: $koneksi
Kueri: $sqlUpdate
Variabel statement: $stmtUpdate

Hasil pemeriksaan aktual:

Statement disiapkan menggunakan $koneksi dan $sqlUpdate, lalu disimpan pada $stmtUpdate.

Status: Selesai

## G.4 Pengikatan Parameter UPDATE
Fungsi: mysqli_stmt_bind_param()
Statement: $stmtUpdate
String tipe: ssisssssi
Jumlah parameter: 9
Primary key: $idUpdate

Hasil pemeriksaan aktual:

Jumlah placeholder, jumlah variabel, dan tipe parameter sama-sama sembilan, dengan urutan yang sesuai.

Status: Selesai

## G.5 Eksekusi Kueri UPDATE
Fungsi eksekusi: mysqli_stmt_execute()
Statement: $stmtUpdate
Pesan keberhasilan: $_SESSION["status_validasi"]
Pesan kegagalan: $_SESSION["form_errors"]
Pemertahanan nilai masukan: $_SESSION["old_input"]
Penutupan statement: mysqli_stmt_close()

Hasil pemeriksaan aktual:

Eksekusi dilakukan setelah parameter diikat. Hasil berhasil dan gagal ditangani, lalu statement ditutup.

Status: Selesai

## G.6 Penanganan Hasil dan Kegagalan UPDATE
Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
Kueri UPDATE gagal disiapkan: Ditangani
Eksekusi UPDATE gagal: Ditangani
Eksekusi UPDATE berhasil: Ditangani
Nilai masukan dipertahankan ketika gagal: Ya
Statement ditutup: Ya
Kode CREATE P13 tetap dipertahankan: Ya

Catatan hasil pemeriksaan:

Cabang UPDATE dan CREATE terpisah. mysqli_report(MYSQLI_REPORT_OFF) ditambahkan agar percabangan gagal berjalan pada PHP 8.1 ke atas.

Status: Selesai

Catatan kendala: Tidak ada.

## H.1 Memahami Pola PRG
Metode pengiriman formulir: POST
Metode setelah redirect: GET
Fungsi redirect: header()
Penghentian pemrosesan: exit
Penyimpanan pesan sementara: Session

Hasil pemeriksaan aktual:

Pemrosesan POST berada sebelum HTML dan diakhiri dengan redirect.

Status: Selesai

## H.2 Penentuan Tujuan Redirect
Variabel pemeriksaan: $updateGagal
Kondisi: Aksi update dan terdapat pesan kesalahan.
Tujuan ketika UPDATE gagal: index.php?id={id}#contact
Tujuan ketika UPDATE berhasil: index.php#contact
Fungsi redirect: header()
Penghentian pemrosesan: exit

Hasil pemeriksaan aktual:

Redirect pada akhir blok POST hanya satu dan tujuannya ditentukan oleh $updateGagal.

Status: Selesai

Catatan kendala: Tidak ada.

## H.3 Pemertahanan Konteks Edit
Kondisi kegagalan UPDATE: Sesuai
Primary key disertakan pada tujuan redirect ketika gagal: Ya
Tujuan redirect ketika gagal: index.php?id={id}#contact
Tujuan redirect ketika berhasil: index.php#contact

Catatan hasil pemeriksaan:

Saat UPDATE gagal, parameter id yang sama disertakan kembali. Saat berhasil, tanpa parameter id.

Status: Selesai

## H.4 Penampilan Flash Message
Variabel pesan kesalahan: $errors
Variabel pesan keberhasilan: $statusValidasi
Tampilan pesan kesalahan: form-feedback-error
Tampilan pesan keberhasilan: form-feedback-success
Fungsi penanganan keluaran: bersihkan()

Hasil pemeriksaan aktual:

Pesan kesalahan: Tersedia
Pesan keberhasilan: Tersedia
Posisi pesan: Sebelum formulir

Status: Selesai

## H.5 Pengelolaan Flash Message dan Session

Hasil pemeriksaan aktual:

Pengambilan form_errors: Sesuai
Pengambilan status_validasi: Sesuai
Pengambilan old_input: Sesuai
Pemeriksaan hasOldInput: Sesuai
Pengambilan blokir_form: Sesuai
Penghapusan session setelah diambil: Sesuai

Status: Selesai

Catatan kendala: Tidak ada.

## I.1 Penyimpanan Nilai Masukan ke Session

Hasil pemeriksaan kode:

Validasi gagal: Tersedia
Record tidak ditemukan: Tersedia
Kueri UPDATE gagal disiapkan: Tersedia
Eksekusi UPDATE gagal: Tersedia

Status pemeriksaan: Sesuai

Catatan kendala: Tidak ada.

## I.2 Pengambilan Nilai Masukan dari Session

Hasil pemeriksaan kode:

Pengambilan $oldInput: Sesuai
Deklarasi $hasOldInput: Sesuai
Penghapusan $_SESSION["old_input"]: Sesuai
Urutan penempatan kode: Sesuai

Status pemeriksaan: Sesuai

Catatan kendala: Tidak ada.

## I.3 Penentuan Sumber Nilai Formulir

Hasil pemeriksaan kode:

$nilaiForm menggunakan $dataEdit ketika record ditemukan dan tidak ada old input: Sesuai
$nilaiForm menggunakan $oldInput ketika old input tersedia: Sesuai
$minatForm menggunakan sumber nilai yang sesuai: Sesuai

Status pemeriksaan: Sesuai

Catatan kendala: Tidak ada.

## I.4 Pengujian Pemertahanan Nilai Formulir

Belum diuji. Isian di bawah adalah hasil yang diharapkan. Cocokkan dengan pengujian, ubah statusnya, lalu hapus catatan ini.

ID record: [Isi]
Nama: [Isi]

Hasil pengujian:

Elemen formulir	Hasil tampilan
Nama	Sesuai
Email	Sesuai
Semester	Sesuai
Tanggal	Sesuai
Radio jenis pesan	Sesuai
Checkbox minat	Sesuai
Select program studi	Sesuai
Pesan	Sesuai

Catatan hasil pengujian:

Setelah semester diisi 0, muncul pesan "Semester harus berupa angka 1 sampai 14." dan semua isian sebelumnya tetap tampil.

Status pengujian: Belum diuji

Catatan kendala: Belum diuji.

I.5 Pengujian Primary Key dan Record Tidak Ditemukan

Belum diuji. Isian di bawah adalah hasil yang diharapkan. Cocokkan dengan pengujian, ubah statusnya, lalu hapus catatan ini.

ID tidak valid yang diuji: 0
Pesan kesalahan: Ditampilkan
Formulir: Tidak diblokir
ID positif tanpa record: 9999
Pesan data tidak ditemukan: Ditampilkan
Formulir edit: Ditampilkan
Tombol Simpan Perubahan: Tidak ditampilkan

Catatan hasil pengujian:

?id=0 menampilkan "ID data tidak valid.", sedangkan ?id=9999 menampilkan "Data dengan ID tersebut tidak ditemukan."

Status pengujian: Belum diuji

Catatan kendala: Belum diuji.

## J.1 Memastikan Pemisahan Aksi Formulir
Formulir tambah: aksi = tambah, primary key tidak dikirimkan
Formulir edit: aksi = update, primary key sesuai ID record yang dipilih
Record tidak ditemukan: aksi dan primary key UPDATE tidak dikirimkan

Catatan hasil pemeriksaan:

Kedua mode mengirimkan aksi yang berbeda melalui input tersembunyi.

Status: Selesai

Catatan kendala: Tidak ada.

## J.2 Memastikan Formulir Edit Berdasarkan Record

Belum diuji. Isian di bawah adalah hasil yang diharapkan. Cocokkan dengan pengujian, ubah statusnya, lalu hapus catatan ini.

Data awal formulir: Ditampilkan
Tombol Simpan Perubahan: Ditampilkan
Tautan Batal: Ditampilkan
Pesan data tidak ditemukan: Ditampilkan
Tombol pengiriman saat record tidak ditemukan: Tidak ditampilkan
Tombol Kirim dan Batal mode tambah: Ditampilkan

Catatan hasil pengujian:

Tombol Simpan Perubahan hanya muncul jika record ditemukan.

Status: Belum diuji

Catatan kendala: Belum diuji.

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir

Belum diuji. Isian di bawah adalah hasil yang diharapkan. Cocokkan dengan pengujian, ubah statusnya, lalu hapus catatan ini.

Kondisi penampilan: if (!$blokirForm)
Pengujian kondisi normal: Formulir ditampilkan
Pengujian sementara $blokirForm = true: Formulir disembunyikan
Setelah perintah sementara dihapus: Formulir ditampilkan
Perintah pengujian sementara sudah dihapus: Ya

Catatan hasil pengujian:

Penampilan formulir mengikuti nilai $blokirForm.

Status: Belum diuji

Catatan kendala: Belum diuji.

## J.4 Memverifikasi Hasil UPDATE melalui READ

Belum diuji. Isian di bawah adalah hasil yang diharapkan. Cocokkan dengan pengujian, ubah statusnya, lalu hapus catatan ini.

ID record: [Isi]
Nama sebelum UPDATE: [Isi]
Nama setelah UPDATE: [Isi]
Proses UPDATE: Berhasil
Pesan keberhasilan: Ditampilkan
Data terbaru pada READ: Ditampilkan
Kesesuaian data hasil READ: Sesuai

Catatan hasil pengujian:

Muncul pesan "Perubahan data berhasil disimpan." dan daftar kontak menampilkan data terbaru.

Status: Belum diuji

Catatan kendala: Belum diuji.