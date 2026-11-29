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
## Pengujian Integrasi Koneksi
## Pengujian Integrasi Koneksi (Pertemuan 11)
Integrasi Berkas Koneksi: Pemanggilan require_once("koneksi.php"); pada index.php sudah sesuai dan tidak ada kesalahan penulisan.
Ketersediaan Koneksi: File index.php sudah memuat koneksi.php sebelum baris kode yang membutuhkan variabel $koneksi, dan pengecekan kegagalan koneksi (die()) tetap berada di dalam koneksi.php.