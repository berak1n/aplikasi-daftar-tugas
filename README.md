# Aplikasi Daftar Tugas (To-Do List)

Aplikasi web manajemen tugas harian berbasis multi-akun yang dibangun menggunakan **Laravel**, **Tailwind CSS**, dan **MySQL**.

## Fitur Utama
- **Autentikasi Multi-Akun:** Registrasi, login, dan logout dengan isolasi data pribadi tiap pengguna.
- **Manajemen Tugas (CRUD):** Tambah, edit, tandai selesai/batal, dan hapus tugas.
- **Prioritas & Tenggat Waktu:** Label prioritas (`Rendah`, `Sedang`, `Tinggi`) serta penanda otomatis jika melewati batas waktu (*deadline*).
- **Pencarian & Filter:** Cari tugas berdasarkan judul dan saring berdasarkan status pengerjaan.

## Cara Menjalankan di Lokal
1. Clone repositori ini:
   ```bash
   git clone https://github.com/berak1n/aplikasi-daftar-tugas.git
   cd aplikasi-daftar-tugas
   ```
2. Instal dependensi dan salin konfigurasi lingkungan:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Atur nama database MySQL pada file `.env`, lalu jalankan migrasi dan server lokal:
   ```bash
   php artisan migrate
   php artisan serve
   ```