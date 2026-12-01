# OutfitMaker — Lemari Digital Pribadi & Perencana Gaya

## Identitas Pembuat
- **Nama:** Ade Yahya Hendriawan
- **NIM:** H1D025090
- **Program Studi:** Informatika — Universitas Jenderal Soedirman (UNSOED)
- **Keterangan:** Website ini dibuat untuk menyelesaikan tugas proyek mata kuliah **Pemrograman Web 1**.

---

## Tentang Website

**OutfitMaker** adalah aplikasi web **lemari pakaian digital pribadi (*Personal Digital Wardrobe*) dan perencana kombinasi outfit harian**. Aplikasi ini membantu pengguna mendigitalisasi koleksi pakaian yang dimiliki, mengelompokkannya berdasarkan kategori, serta memadupadankan pakaian menjadi kombinasi outfit siap pakai untuk berbagai acara.

### Fitur Utama
- **Landing Page, Login & Register**: Halaman pengenalan aplikasi, pendaftaran akun baru, dan autentikasi pengguna.
- **Dashboard**: Ringkasan statistik jumlah item pakaian dan outfit tersimpan, daftar outfit terbaru, serta pakaian yang baru saja ditambahkan.
- **My Wardrobe**: Manajemen koleksi pakaian pribadi (tambah, ubah, hapus, filter berdasarkan kategori `Atasan`, `Bawahan`, `Sepatu`, `Aksesori`, pencarian, dan pemilihan warna dominan secara manual dengan kode HEX).
- **Outfit Creator**: Kanvas penyusunan kombinasi outfit dari item yang ada di lemari beserta pratinjau komposisi outfit secara langsung (*live preview*).
- **My Outfits**: Galeri koleksi outfit yang telah disimpan lengkap dengan filter acara (`Kuliah`, `Hangout`, `Formal`, `Olahraga`, `Sehari-hari`), pencarian, pengurutan, detail komposisi, edit, dan hapus.

---

## Teknologi yang Digunakan

- **Backend:** PHP Native (dengan **PDO** untuk koneksi database dan proteksi **CSRF** serta hashing password `password_hash`)
- **Database:** MySQL / MariaDB (`outfitmaker`)
- **Frontend:** HTML5, CSS3 (Editorial Design System, Full Width Layout), dan Vanilla JavaScript
- **Tipografi:** Google Fonts (`Playfair Display` & `Plus Jakarta Sans`)
- **Web Server Lokal:** Apache & MySQL via **XAMPP**

---

## Cara Menjalankan Website

1. **Siapkan Folder Proyek**
   - Pastikan folder proyek `OutfitMaker` berada di dalam direktori `htdocs` milik XAMPP (contoh: `C:\xampp\htdocs\OutfitMaker`).

2. **Jalankan XAMPP**
   - Buka **XAMPP Control Panel**, lalu klik **Start** pada modul **Apache** dan **MySQL**.

3. **Impor Database**
   - Buka browser dan akses `http://localhost/phpmyadmin`.
   - Buat database baru bernama `outfitmaker` (atau langsung impor file `database.sql` yang sudah menyertakan perintah `CREATE DATABASE`).
   - Pilih tab **Import**, unggah file `database.sql` dari folder proyek, lalu klik **Go / Import**.

4. **Periksa Konfigurasi Database**
   - Pastikan pengaturan di `config/database.php` sudah sesuai dengan lingkungan MySQL lokal Anda (bawaan: host `localhost`, database `outfitmaker`, user `root`, password kosong `''`).

5. **Buka Website di Browser**
   - Akses aplikasi melalui URL:
     ```text
     http://localhost/OutfitMaker/
     ```
