# HASIL PERTEMUAN README (P13)
Nama: Atikah Lutfiah Ramadhani Rahman  
NIM: 2622500041  
Kelas: SI1J  
Mata Kuliah: Pemrograman Web Dasar  
Pertemuan: 13  
Materi: CRUD - UPDATE I: Pemilihan Data dan Formulir Edit  
Semester: Gasal 2026/2027  
Institusi: Institut Sains dan Bisnis Atma Luhur

## A. PENDAHULUAN

Pada pertemuan 13 ini, saya melanjutkan pengerjaan aplikasi web dari pertemuan sebelumnya, yaitu P12. Materi yang dipelajari pada pertemuan ini adalah tahap awal operasi UPDATE, yaitu memilih data kontak yang sudah tersimpan di dalam basis data dan menampilkannya kembali ke dalam formulir edit.

Sebelum mulai mengerjakan P13, saya menggunakan salinan folder dari P12 agar hasil pekerjaan sebelumnya tetap tersimpan dan tidak berubah.

Pada praktikum ini, saya mempelajari cara menggunakan parameter GET untuk mengambil ID data, melakukan validasi ID, mengambil data berdasarkan primary key menggunakan MySQLi Prepared Statement, serta menampilkan data lama ke dalam formulir.

### A.1 Tujuan Praktikum

Tujuan dari praktikum P13 adalah:

1. Melanjutkan aplikasi web yang sudah dibuat pada P12.
2. Menambahkan pilihan Edit pada data kontak.
3. Mengirimkan ID data menggunakan metode GET.
4. Memeriksa dan memvalidasi ID yang diterima.
5. Mengambil satu data kontak berdasarkan ID menggunakan MySQLi Prepared Statement.
6. Menampilkan data yang sudah tersimpan ke dalam formulir edit.

### A.2 Batasan Pengerjaan

Pada pertemuan ini, saya hanya mengerjakan proses pemilihan data dan menampilkan data lama pada formulir edit. Untuk proses menyimpan perubahan data belum dikerjakan karena akan dilanjutkan pada pertemuan berikutnya, yaitu P14.

---

## B. PERSIAPAN PENGERJAAN P13

### B.1 Pemeriksaan Hasil P12

Sebelum mengerjakan P13, saya terlebih dahulu memeriksa hasil pekerjaan P12. Pemeriksaan dilakukan untuk memastikan fitur yang sudah dibuat sebelumnya masih dapat digunakan.

Hal-hal yang diperiksa meliputi:

- Tampilan halaman profil dan navigasi.
- Formulir Kontak.
- Proses pengiriman data kontak.
- Penyajian data kontak dari basis data.
- Proses penyimpanan data baru.

**Hasil pemeriksaan:**

[Tuliskan hasil pemeriksaan aplikasi P12.]

### B.2 Persiapan Folder dan Berkas

Setelah melakukan pemeriksaan P12, saya membuat salinan folder untuk pengerjaan P13.

Lokasi folder:

`C:\laragon\www\PWD\2627\SI1J\2622500041-PWD-SI1J-2627O\pertemuan-13\`

Susunan berkas proyek:

```text
pertemuan-13/
├── index.php
├── fungsi.php
├── koneksi.php
├── script.js
├── style.css
├── README.md
├── db_pwd_2622500041.sql
└── img/
    └── foto-profil.jpg
```

Berkas tersebut digunakan untuk menjalankan dan mengembangkan aplikasi web pada pertemuan 13.

### B.3 Pemeriksaan Basis Data

Saya juga memeriksa basis data melalui phpMyAdmin untuk memastikan tabel kontak masih tersedia dan dapat digunakan.

Data basis data yang digunakan:

- Nama basis data: `db_pwd_2622500041`
- Nama tabel: `tbl_kontak_2622500041`
- Primary key: `id`

Pemeriksaan dilakukan untuk memastikan tabel memiliki primary key yang digunakan sebagai identitas setiap data kontak.

**Hasil pemeriksaan:**

[Tuliskan hasil pemeriksaan basis data.]

---

## C. MEMPELAJARI PROSES PEMILIHAN DATA

Pada bagian ini, saya mempelajari bagaimana cara memilih salah satu data kontak yang sudah tersimpan di dalam basis data untuk ditampilkan kembali pada formulir edit.

Proses ini dimulai dari halaman penyajian data kontak. Setiap data nantinya memiliki tautan Edit yang digunakan untuk memilih data berdasarkan ID.

Tahapan yang dilakukan adalah:

1. Menampilkan seluruh data kontak.
2. Menambahkan tautan Edit pada setiap data.
3. Mengirimkan ID melalui URL menggunakan GET.
4. Melakukan validasi terhadap ID.
5. Mengambil data berdasarkan ID dari basis data.
6. Menampilkan data lama pada formulir edit.

ID digunakan karena setiap data kontak memiliki identitas yang berbeda sehingga aplikasi dapat mengetahui data mana yang dipilih.

### C.1 Penggunaan Metode GET

Metode GET digunakan untuk mengirimkan ID melalui alamat URL.

Contoh:

`index.php?id=9#contact`

Pada alamat tersebut, nilai `9` merupakan ID data yang akan dipilih. Sementara itu, `#contact` digunakan untuk mengarahkan halaman ke bagian formulir Kontak.

---

## D. MENAMBAHKAN TAUTAN EDIT PADA DATA KONTAK

Pada bagian ini, saya menambahkan tautan Edit pada setiap data kontak yang ditampilkan. Tautan tersebut digunakan untuk memilih data yang ingin diedit.

Kode yang digunakan:

```php
<p>
    <a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">
        Edit
    </a>
</p>
```

Dengan adanya tautan tersebut, pengguna dapat memilih data berdasarkan ID masing-masing.

### Hasil Pengujian

Pengujian dilakukan dengan mencoba memilih tautan Edit pada salah satu data kontak.

Hal yang diperiksa:

- Tautan Edit muncul pada data kontak.
- ID yang dikirim sesuai dengan data yang dipilih.
- Alamat URL menampilkan parameter ID.
- Halaman mengarah ke bagian formulir Kontak.

**Hasil pengujian:**

[Tuliskan hasil pengujian setelah dicoba.]

---

## E. MENERIMA DAN MEMVALIDASI ID MENGGUNAKAN GET

Setelah tautan Edit dibuat, langkah berikutnya adalah menerima ID yang dikirim melalui URL.

Pada bagian ini, saya menggunakan `$_GET` untuk mengambil nilai ID. Nilai tersebut kemudian diperiksa terlebih dahulu agar hanya ID berupa bilangan bulat positif yang dapat digunakan.

Validasi dilakukan menggunakan `FILTER_VALIDATE_INT`.

Contoh kode validasi:

```php
$idValid = filter_var(
    $idInput,
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);

Jika ID yang dimasukkan tidak sesuai, aplikasi akan menampilkan pesan:

`ID data tidak valid.`

### Hasil Pengujian

Pengujian dilakukan dengan mencoba beberapa nilai ID melalui alamat URL.

| ID yang Dimasukkan | Keterangan |
|---|---|
| 9 | ID berupa bilangan bulat positif |
| abc | ID berupa teks |
| 0 | ID bernilai nol |

Dari pengujian tersebut, saya memeriksa apakah aplikasi dapat membedakan ID yang valid dan tidak valid.

**Hasil pengujian:**

## F. MENGAMBIL DATA BERDASARKAN ID MENGGUNAKAN MYSQLI PREPARED STATEMENT

Setelah ID berhasil divalidasi, langkah selanjutnya adalah mengambil data kontak berdasarkan ID tersebut.

Pengambilan data dilakukan menggunakan perintah SELECT dengan kondisi berdasarkan primary key.

Kueri SQL yang digunakan:

```sql
SELECT * FROM tbl_kontak_2622500041 WHERE id = ?
```

Pada proses ini, saya menggunakan MySQLi Prepared Statement agar nilai ID dikirim melalui parameter dan tidak digabungkan langsung ke dalam perintah SQL.

Beberapa fungsi yang digunakan yaitu:

1. `mysqli_prepare()` untuk menyiapkan perintah SQL.
2. `mysqli_stmt_bind_param()` untuk mengikat nilai parameter ID.
3. `mysqli_stmt_execute()` untuk menjalankan perintah SQL.
4. `mysqli_stmt_get_result()` untuk mendapatkan hasil kueri.
5. `mysqli_fetch_assoc()` untuk mengambil data dalam bentuk array asosiatif.

Data yang berhasil ditemukan kemudian disimpan ke dalam variabel `$dataEdit`.

Jika data tidak ditemukan, aplikasi akan menampilkan pesan bahwa data dengan ID tersebut tidak tersedia.

### Hasil Pengujian

Pengujian dilakukan menggunakan ID yang sudah tersedia di dalam tabel kontak dan ID yang tidak memiliki data.

| Pengujian | Hasil |
|---|---|
| Mengambil data dengan ID yang tersedia | [Isi hasil] |
| Mengambil data dengan ID yang tidak tersedia | [Isi hasil] |

**Catatan:**

Pada tahap ini, saya memeriksa apakah data yang dipilih dapat diambil dari basis data dan apakah aplikasi dapat menangani kondisi ketika data tidak ditemukan.

## G. MENAMPILKAN DATA LAMA PADA FORMULIR EDIT

Setelah data berhasil diambil dari basis data, langkah berikutnya adalah menampilkan data tersebut kembali pada formulir Kontak.

Proses ini disebut prefill, yaitu mengisi formulir menggunakan data yang sudah tersimpan sebelumnya.

Data yang ditampilkan meliputi:

- Nama.
- Email.
- Semester.
- Tanggal.
- Jenis pesan.
- Program studi.
- Topik yang diminati.
- Isi pesan.

### G.1 Menentukan Nilai Awal Formulir

Pada bagian ini, saya menggunakan variabel `$nilaiForm` sebagai sumber nilai yang akan ditampilkan pada formulir.

Jika pengguna sedang membuka mode edit, nilai formulir diambil dari `$dataEdit`. Sementara itu, jika pengguna membuka formulir tambah, nilai yang digunakan berasal dari `$oldInput`.

### G.2 Menampilkan Data Minat

Data minat yang tersimpan dalam basis data perlu diolah terlebih dahulu agar dapat ditampilkan kembali pada checkbox.

Contoh data yang tersimpan:

`HTML, CSS`

Data tersebut diubah menjadi array menggunakan fungsi `explode()` dan `array_map()`.

Contoh kode:

```php
$minatForm = $recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);
```

Dengan cara tersebut, pilihan minat yang sebelumnya disimpan dapat ditampilkan kembali pada formulir edit.

### G.3 Mengisi Nilai Input dan Textarea

Data lama ditampilkan kembali pada elemen input dan textarea menggunakan variabel `$nilaiForm`.

Pengisian dilakukan pada bagian:

| Elemen Formulir | Data yang Ditampilkan |
|---|---|
| Nama | Nama yang tersimpan |
| Email | Email yang tersimpan |
| Semester | Semester yang tersimpan |
| Tanggal | Tanggal yang tersimpan |
| Pesan | Isi pesan yang tersimpan |

Untuk menjaga keamanan tampilan, data yang dimasukkan ke dalam HTML menggunakan fungsi `bersihkan()`.

### G.4 Menampilkan Pilihan Radio, Checkbox, dan Select

Selain input teks, formulir juga memiliki pilihan radio, checkbox, dan select.

Pada mode edit, pilihan tersebut harus menyesuaikan dengan data yang sebelumnya sudah disimpan.

Pengujian dilakukan untuk memeriksa:

- Jenis pesan yang dipilih sebelumnya.
- Topik minat yang sudah dipilih.
- Program studi yang tersimpan.
- Kesesuaian pilihan dengan data di dalam basis data.

**Hasil pengujian:**

[Tuliskan hasil pemeriksaan tampilan pilihan formulir.]

### G.5 Perbedaan Formulir Tambah dan Edit

Pada P13, formulir tambah tetap digunakan seperti pada P12. Sedangkan formulir edit hanya digunakan untuk menampilkan data lama yang sudah dipilih.

Proses menyimpan perubahan pada formulir edit belum diterapkan karena akan dilanjutkan pada P14.

**Hasil pemeriksaan:**

[Tuliskan hasil pemeriksaan formulir tambah dan formulir edit.]

## H. KESIMPULAN

Setelah mengerjakan praktikum P13, saya memahami cara memilih data kontak yang sudah tersimpan di dalam basis data berdasarkan primary key.

Pada praktikum ini saya menambahkan tautan Edit, menggunakan metode GET untuk mengirimkan ID, melakukan validasi ID, dan mengambil data menggunakan MySQLi Prepared Statement.

Data yang berhasil diambil kemudian ditampilkan kembali pada formulir edit sebagai nilai awal. Dengan demikian, pengguna dapat melihat data sebelumnya sebelum melakukan perubahan.

Untuk proses menyimpan perubahan data belum dikerjakan pada pertemuan ini karena akan dilanjutkan pada P14.

## I. BERKAS YANG DIGUNAKAN

Berikut beberapa berkas yang digunakan dalam pengerjaan P13:

| No. | Nama Berkas | Keterangan |
|---|---|---|
| 1 | `index.php` | Halaman utama aplikasi dan formulir edit. |
| 2 | `fungsi.php` | Menyimpan fungsi pendukung PHP. |
| 3 | `koneksi.php` | Mengatur koneksi ke basis data. |
| 4 | `script.js` | Berisi kode JavaScript. |
| 5 | `style.css` | Mengatur tampilan halaman web. |
| 6 | `README.md` | Dokumentasi pengerjaan praktikum. |
| 7 | `db_pwd_2622500041.sql` | Berkas basis data. |
| 8 | `img/` | Menyimpan gambar yang digunakan aplikasi. |

## J. GIT DAN GITHUB

Setelah pengerjaan P13 selesai, saya menyimpan perubahan menggunakan Git dan mengirimkannya ke repository GitHub.

Perintah yang digunakan:
bash
git add .
git commit -m "menyelesaikan praktikum P13"
git push origin main

Informasi repository:

- Branch: `main`
- Repository: [Masukkan link GitHub]
- Status commit: [Berhasil/Belum berhasil]
- Status push: [Berhasil/Belum berhasil]

## K. DAFTAR PUSTAKA

1. Japriadi, Yohanes Setiawan. Modul P13 Pemrograman Web Dasar OBE 2026/2027 Gasal.
2. PHP Manual. https://www.php.net/manual/en/
3. MySQL Reference Manual. https://dev.mysql.com/doc/
4. GitHub Docs. https://docs.github.com/