# CI4_Project_25.230.0046 - Integrasi AdminLTE 3.2

Nama: Fathur Rizky Mutakin — NIM: 25.230.0046 — Sistem Informasi

Proyek CodeIgniter 4 dengan integrasi template dashboard admin **AdminLTE 3.2** (Bootstrap 4) menggunakan struktur View Layouts modular.

## Cara Menjalankan

1. Install dependensi PHP (jika belum ada folder `vendor/`):
   ```bash
   composer install
   ```
2. Salin file `env` menjadi `.env` (opsional, untuk mode development):
   ```bash
   cp env .env
   ```
3. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
4. Buka di browser:
   - Dashboard: `http://localhost:8080/` atau `http://localhost:8080/dashboard`
   - Profil Mahasiswa: `http://localhost:8080/profil`

## Struktur Layout Modular (`app/Views/layout/`)

- `header.php` — tag `<head>` dan pemanggilan CSS AdminLTE & Font Awesome
- `topbar.php` — navbar atas dan dropdown profil pengguna
- `sidebar.php` — menu navigasi samping (`Dashboard`, `Profil Mahasiswa`)
- `footer.php` — footer copyright dan pemanggilan JavaScript (jQuery, Bootstrap, AdminLTE)
- `main.php` — kerangka utama menggunakan `$this->renderSection()` & `$this->include()`

## Kredit

- Framework: [CodeIgniter 4](https://codeigniter.com/)
- Admin Template: [AdminLTE 3.2](https://adminlte.io/) (MIT License)
