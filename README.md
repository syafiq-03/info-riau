# InfoRiau - Portal Informasi Daerah Provinsi Riau

Aplikasi web *full-stack* untuk menampilkan profil Provinsi Riau beserta informasi kabupaten dan kota di dalamnya, dilengkapi dengan panel administrator untuk pengelolaan data wilayah secara dinamis.

## Fitur Utama
- **Portal Publik:** Menampilkan statistik utama Provinsi Riau, pencarian instan berdasarkan nama daerah atau julukan, penyaring kategori wilayah, serta jendela detail destinasi wisata unggulan.
- **Autentikasi Admin:** Sistem masuk terproteksi berbasis sesi PHP dan enkripsi kata sandi (`password_hash`).
- **Manajemen Data Wilayah:** Dashboard pengelola dengan kartu ringkasan statistik otomatis, pencarian tabel langsung, serta fitur tambah, ubah, dan hapus data wilayah menggunakan *prepared statements*.

## Teknologi yang Digunakan
- **Backend:** PHP Native & MySQL / MariaDB
- **Frontend:** Tailwind CSS, Lucide Icons, Plus Jakarta Sans
- **Lingkungan Pengembangan:** Laragon & Git

## Cara Menjalankan di Lokal
1. Kloning repositori ini ke dalam direktori server lokal pada komputer Anda.
2. Buat database baru bernama `db_info_riau`, lalu impor file `db-info-riau.sql`.
3. Salin file `config/koneksi.example.php` menjadi `config/koneksi.php` dan sesuaikan pengaturan koneksi database lokal.
4. Buka aplikasi melalui browser di alamat `http://localhost/info-riau` atau `http://info-riau.test`.
