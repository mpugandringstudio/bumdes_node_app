# BUMDes Digital Management System (PHP Native Version)

Aplikasi ini telah dimigrasikan dari Node.js ke PHP Native 8 untuk kompatibilitas penuh dengan XAMPP.

## Persyaratan
- PHP 8.0 atau lebih baru
- MySQL / MariaDB (XAMPP include)

## Cara Instalasi di XAMPP
1. **Pindahkan File**: Salin semua file project ini ke dalam folder `C:\xampp\htdocs\bumdes-digital`.
2. **Database**:
   - Buka phpMyAdmin (`http://localhost/phpmyadmin`).
   - Buat database baru dengan nama `bumdes_db`.
   - Import file `database.sql` ke dalam database `bumdes_db`.
3. **Konfigurasi**:
   - Buka `config.php` dan pastikan `DB_USER`, `DB_PASSWORD`, dan `DB_NAME` sesuai dengan settingan XAMPP Anda.
4. **Jalankan**:
   - Akses melalui browser di `http://localhost/bumdes-digital`.

## Fitur
- **Dashboard**: Ringkasan eksekutif armada, stok, dan kas.
- **Gudang (Stok)**: Manajemen stok beras dan bungkil sawit dengan rekam mutasi IN/OUT.
- **Armada & Logistik**: Database unit kendaraan dan penerbitan Surat Jalan (SJ).
- **BRILink**: Pencatatan transaksi harian dan manajemen saldo kas/bank.
