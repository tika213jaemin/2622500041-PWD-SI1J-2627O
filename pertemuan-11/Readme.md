# pertemuan-11
• Host: localhost menunjukkan bahwa MySQL berjalan pada komputer lokal. 
• Username: root merupakan nama pengguna MySQL yang digunakan pada lingkungan pengembangan 
lokal. 
• Password: "" menunjukkan bahwa kata sandi dikosongkan sesuai konfigurasi MySQL lokal yang 
digunakan. 
• Database: db_pwd_nim merupakan nama basis data yang digunakan. Ganti nim dengan NIM masing
masing mahasiswa. 

• Host: localhost menunjukkan bahwa MySQL berjalan pada komputer lokal. 
• Username: root merupakan nama pengguna MySQL yang digunakan pada lingkungan pengembangan 
lokal. 
• Password: "" menunjukkan bahwa kata sandi dikosongkan sesuai konfigurasi MySQL lokal yang 
digunakan. 
• Database: nama basis data yang akan diakses oleh aplikasi. 

# Hasil Akhir P11
1. Koneksi PHP dengan MySQL menggunakan MySQLi melalui berkas 
2. Pengambilan data kontak dari tabel 
tbl_kontak_nim 
koneksi.php . 
menggunakan perintah SQL 
3. Pengolahan hasil kueri menggunakan 
mysqli_fetch_assoc() 
SELECT . 
dan larik PHP. 
4. Penyajian data kontak dari basis data pada halaman web menggunakan perulangan 
5. Pengamanan keluaran HTML menggunakan 
htmlspecialchars() 
melalui fungsi 
foreach . 
bersihkan()
6. Penanganan kondisi ketika data kontak tidak tersedia. 

## Pengujian Integrasi Koneksi (Pertemuan 11)
Integrasi Berkas Koneksi: Pemanggilan require_once("koneksi.php"); pada index.php sudah sesuai dan tidak ada kesalahan penulisan.
Ketersediaan Koneksi: File index.php sudah memuat koneksi.php sebelum baris kode yang membutuhkan variabel $koneksi, dan pengecekan kegagalan koneksi (die()) tetap berada di dalam koneksi.php.

##hasil akhir
Persiapan: Penyalinan baseline P10 ke pertemuan-11\, pengecekan layanan Apache & MySQL di Laragon, serta verifikasi basis data db_pwd_nim dan tabel tbl_kontak_nim di phpMyAdmin.
Koneksi (koneksi.php): Pembuatan berkas koneksi dengan MySQLi serta hasil uji coba saat koneksi berhasil maupun gagal.
Integrasi (index.php): Pemuatan koneksi.php dengan require_once() dan hasil pengujian akses halaman utama.
Operasi READ & Tampilan: Hasil eksekusi kueri SELECT, pengambilan data dengan mysqli_fetch_assoc(), serta pengujian tampilan data di web (termasuk saat tabel kosong).
Ekspor Basis Data: Proses ekspor dan penyimpanan berkas