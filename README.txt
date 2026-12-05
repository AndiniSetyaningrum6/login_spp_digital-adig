SISTEM PEMBAYARAN SPP DIGITAL - LOGIN, LOGOUT, DAN KELOLA DATA (BENDAHARA)
===========================================================================

A. ALUR YANG SEKARANG ADA
-------------------------
1. Login (login.php) sebagai bendahara: username "admin", password "admin".
   Bendahara merangkap sebagai administrator, jadi tidak ada role admin terpisah.
2. Setelah login berhasil muncul halaman selamat datang (index.php).
   Karena role-nya bendahara, di bawahnya ada Menu Bendahara:
   Data Kelas, Data Siswa, dan Data Tagihan.
3. Setiap menu punya form tambah (insert), tombol Edit (update), dan tombol Hapus (delete).
4. Logout (logout.php) mengakhiri sesi dan kembali ke halaman login.


B. TAMPILAN YANG PUNYA FUNGSI INSERT, EDIT, DAN DELETE (SISI BENDAHARA/ADMINISTRATOR)
-----------------------------------------------------------------------------
Sesuai proses "Kelola Data Siswa", "Kelola Data Kelas", dan "Kelola Data Tagihan"
pada DFD Level 2 di SRS. Datanya mengikuti ERD 1.

- Data Kelas   (kelas.php)   : tambah, edit, dan hapus kelas.
- Data Siswa   (siswa.php)   : tambah, edit, dan hapus siswa (NIS, nama, jenis kelamin, kelas).
- Data Tagihan (tagihan.php) : tambah, edit, dan hapus tagihan (siswa, periode, nominal, jatuh tempo).

Jika hanya diminta satu tampilan, gunakan Data Siswa sebagai contoh utama.


C. CARA COBA
------------
1. Jalankan Apache dan MySQL di XAMPP.
2. phpMyAdmin > Import > pilih spp_digital.sql (database baru bernama spp_digital;
   aman diimport ulang, data tidak dobel). Database lama db_spp tidak dipakai lagi.
3. Salin semua file ke C:\xampp\htdocs\login_spp_digital
4. Buka http://localhost/login_spp_digital/login.php lalu login dengan admin / admin.
5. Isi data berurutan: Data Kelas, lalu Data Siswa, lalu Data Tagihan,
   karena ketiganya saling berelasi.


D. KETENTUAN SISTEM
-------------------
1. Hanya role bendahara yang bisa membuka Data Kelas, Data Siswa, dan Data Tagihan.
   Role lain yang mencoba membuka akan ditolak, dan yang belum login diarahkan ke login.
2. Urutan pengisian: kelas dulu, lalu siswa, lalu tagihan.
   Form tambah siswa baru muncul kalau sudah ada kelas, dan form tambah tagihan
   baru muncul kalau sudah ada siswa.
3. Kelas yang masih memiliki siswa tidak bisa dihapus (muncul pesan peringatan).
4. Menghapus siswa juga menghapus semua tagihan milik siswa tersebut.
5. NIS harus unik. NIS yang sudah terdaftar akan ditolak.
6. Semua kolom pada form tambah wajib diisi. Nominal tagihan harus lebih dari 0.
7. Tagihan baru otomatis berstatus "belum lunas".
8. Setiap penghapusan meminta konfirmasi terlebih dahulu.
   Cara edit: klik tombol Edit, form terisi data lama, ubah datanya, lalu klik
   Simpan Perubahan (Batal untuk membatalkan).
   NIS siswa tidak bisa diubah saat edit karena menjadi kunci data. Jika salah
   ketik NIS, hapus siswa tersebut lalu tambahkan ulang.
   Pada edit tagihan, status bisa diubah antara belum lunas dan lunas.
9. Form pendaftaran (daftar.php) hanya untuk wali murid dan siswa.
   Akun bendahara dibuat lewat database.


E. DAFTAR FILE
--------------
login.php        : form dan proses login
logout.php       : proses logout
daftar.php       : pendaftaran wali murid dan siswa
index.php        : halaman selamat datang dan menu
cek_admin.php    : penjaga akses halaman khusus bendahara
header_admin.php : tampilan atas (menu navigasi) halaman bendahara
kelas.php        : kelola data kelas (tambah, edit, hapus)
siswa.php        : kelola data siswa (tambah, edit, hapus)
tagihan.php      : kelola data tagihan (tambah, edit, hapus)
koneksi.php      : koneksi ke database spp_digital
spp_digital.sql  : struktur dan data awal database

CATATAN: password memakai MD5 mengikuti contoh video. Untuk sistem sungguhan
gunakan password_hash().
