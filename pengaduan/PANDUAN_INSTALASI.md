# Sistem Pengaduan Layanan Sekolah - Panduan XAMPP

1. Install XAMPP, buka XAMPP Control Panel, Start **Apache** dan **MySQL**.
2. Ekstrak folder `pengaduan` ke `C:\xampp\htdocs\` sehingga menjadi `C:\xampp\htdocs\pengaduan`.
3. Buka http://localhost/phpmyadmin -> tab **Import** -> pilih `database.sql` -> **Import**
   (database `pengaduan_sekolah` dibuat otomatis).
4. Buka http://localhost/pengaduan/
5. Jika user/password MySQL berbeda, ubah di `inc/config.php`. Jika nama folder bukan `pengaduan`, ubah `BASE` di file yang sama.
6. Butuh internet (Bootstrap dimuat dari CDN).

## Akun uji
| Role | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| Petugas | petugas | petugas123 |
| Pelapor | pelapor | pelapor123 |

## Alur uji (Job 5)
1. Login tiap role, lalu logout.
2. Pelapor: Buat Laporan -> cek Riwayat.
3. Petugas: Manajemen Pengaduan -> Detail -> ubah status + tanggapan.
4. Pelapor: cek status dan tanggapan berubah.
5. Admin: tambah/edit/hapus akun dan kategori.
6. Akses: login sebagai pelapor lalu buka /pengaduan/admin/dashboard.php atau detail laporan orang lain -> ditolak (403).
