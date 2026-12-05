# pertemuan-12
Pemrograman Web Dasar
Identitas Mahasiswa
Nama: Atikah Lutfiah Ramadhani Rahman
NIM: 2622500041
Program Studi: Sistem Informasi
Kelas: SI1J
Tahun Akademik: 2026/2027
Mata Kuliah: Pemrograman Web Dasar

1. Deskripsi

Pada Pertemuan 12 ini, saya melanjutkan pengembangan website Profil Mahasiswa menggunakan PHP dan MySQL. Pada pertemuan ini saya mempelajari cara mengambil data dari formulir, melakukan validasi input, serta menyimpan data ke dalam basis data.

Website ini memiliki formulir kontak yang dapat digunakan pengunjung untuk mengirimkan informasi berupa nama lengkap, email, semester, tanggal kunjungan, jenis pesan, topik yang diminati, program studi, dan pesan.

Data yang dikirimkan akan diperiksa terlebih dahulu sebelum disimpan ke dalam database MySQL.

2. Tujuan Praktikum
Memahami proses pengolahan data formulir menggunakan PHP.
Menerapkan validasi data yang dikirimkan melalui metode POST.
Memahami penggunaan session dalam PHP.
Menggunakan MySQLi untuk menyimpan data ke database.
Menampilkan kembali data yang sudah tersimpan dari database.

3. Fitur yang Dikerjakan

Formulir kontak menggunakan metode POST.
Validasi nama lengkap.
Validasi alamat email.
Validasi semester.
Validasi tanggal kunjungan.
Validasi jenis pesan.
Validasi topik yang diminati.
Validasi program studi.
Validasi isi pesan.
Penyimpanan data menggunakan perintah INSERT.
Pengambilan data menggunakan perintah SELECT.
Menampilkan data kontak dari database.
Penggunaan session untuk menyimpan pesan kesalahan dan status berhasil.
Penggunaan prepared statement untuk membantu mengamankan proses penyimpanan data.

4. Teknologi yang Digunakan

HTML untuk struktur halaman website.

CSS untuk mengatur tampilan website.

JavaScript untuk interaksi halaman.

PHP untuk memproses data formulir.

MySQL sebagai basis data.

MySQLi untuk menghubungkan PHP dengan MySQL.

Laragon sebagai lingkungan server lokal.

Visual Studio Code sebagai editor kode.

5. Konfigurasi Database

Nama database:
db_pwd_2622500041

Konfigurasi koneksi database terdapat pada file koneksi.php.

Pengaturan koneksi menggunakan:

Host: localhost

Username: root

Password: kosong

Database: db_pwd_2622500041

Tabel yang digunakan:
tbl_kontak_2622500041

6. Struktur Folder

index.php : Halaman utama dan proses pengolahan data formulir.

koneksi.php : Mengatur koneksi PHP dengan database MySQL.

fungsi.php : Menyimpan fungsi bantuan PHP.

style.css : Mengatur tampilan halaman website.

script.js : Mengatur interaksi dan validasi formulir.

foto-profil.jpg : Foto profil mahasiswa.

Readme.md : Dokumentasi proyek.

7. Cara Menjalankan Program

Jalankan aplikasi Laragon.

Aktifkan Apache dan MySQL.

Pastikan database db_pwd_2622500041 sudah tersedia.

Pastikan tabel kontak sudah dibuat di phpMyAdmin.

Simpan folder proyek di dalam direktori C:\laragon\www.

Buka browser.

Masukkan alamat localhost sesuai lokasi folder proyek.

Website Profil Mahasiswa akan ditampilkan.

8. Pengujian Program

Pengujian dilakukan dengan mengisi formulir kontak pada halaman website.

Data yang dimasukkan meliputi nama lengkap, email, semester, tanggal kunjungan, jenis pesan, topik yang diminati, program studi, dan pesan.

Setelah tombol Kirim ditekan, PHP melakukan pemeriksaan terhadap data yang dimasukkan. Jika data sudah sesuai dengan ketentuan validasi, data akan disimpan ke dalam database MySQL dan ditampilkan kembali pada bagian Data Kontak dari Basis Data.

Jika terdapat kesalahan pada input, sistem akan menampilkan pesan kesalahan agar data dapat diperbaiki.
 
 Kesimpulan

Melalui praktikum Pertemuan 12 ini, saya dapat memahami proses pengolahan dan validasi data formulir menggunakan PHP. Saya juga mempelajari cara menyimpan data ke dalam database MySQL serta menampilkan kembali data yang telah tersimpan.

Dengan praktikum ini, website Profil Mahasiswa menjadi lebih interaktif karena sudah dapat menerima, memvalidasi, dan mengelola data kontak melalui basis data.