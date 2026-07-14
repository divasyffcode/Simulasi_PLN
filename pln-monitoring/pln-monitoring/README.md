# PLN Monitoring - Kendaraan & Driver

## Struktur menu (mengikuti 5 BAR)

- **Bar 1 - Data Utama** (`data-utama/`)
- **Bar 2 - Kondisi Kendaraan** (`kondisi-kendaraan/`) - sudah berfungsi penuh (tambah, filter, hapus, export CSV)
- **Bar 3 - Kondisi Driver** (`kondisi-driver/`) - kartu statistik sudah jalan, tabel/form belum (tinggal contek pola dari kondisi-kendaraan)
- **Bar 4 - Kegiatan Operasional** (`kegiatan-operasional/`) - placeholder
- **Bar 5 - Cetak Laporan PDF** (`cetak-laporan/`) - placeholder, perlu install Dompdf

## Cara menjalankan di XAMPP

1. Install XAMPP, nyalakan modul **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Copy folder `pln-monitoring` ke dalam folder `htdocs` XAMPP:
   - Windows: `C:\xampp\htdocs\pln-monitoring`
   - Mac: `/Applications/XAMPP/htdocs/pln-monitoring`
3. Buka `http://localhost/phpmyadmin`, buat database baru bernama `pln_monitoring`.
4. Klik tab **Import**, pilih file `database/setup.sql`, lalu jalankan.
5. Buka `http://localhost/pln-monitoring/` di browser.

## Cek koneksi database

Kalau ada error koneksi, cek file `config/database.php` - pastikan `$user` dan `$pass`
sesuai dengan setting MySQL di XAMPP kamu (default: user `root`, password kosong).

## Yang sudah berfungsi

Halaman **Bar 2 - Kondisi Kendaraan** sudah bisa:
- Tambah data kendaraan (termasuk upload dokumen STNK/KIR)
- Cari & filter berdasarkan kata kunci dan status
- Highlight merah otomatis kalau STNK/KIR mendekati expired (30 hari)
- Hapus data
- Export ke CSV

Gunakan file ini sebagai **contoh pola** untuk membangun Bar 1, 3, dan 4.

## Langkah selanjutnya yang disarankan

1. Duplikasi pola `kondisi-kendaraan/index.php` untuk membangun form dan tabel di
   Bar 3 (Kondisi Driver) dan Bar 4 (Kegiatan Operasional).
2. Install Dompdf untuk Bar 5 (Cetak Laporan PDF):
   ```
   composer require dompdf/dompdf
   ```
3. Tambahkan sistem login sederhana (saat ini "Halo, admin" masih statis).
