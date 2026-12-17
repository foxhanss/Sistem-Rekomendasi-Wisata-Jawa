# 🌏 Sistem Rekomendasi Pemilihan Destinasi Wisata di Pulau Jawa

Aplikasi berbasis web yang dikembangkan untuk membantu pengguna menemukan dan memilih destinasi wisata di Pulau Jawa berdasarkan kriteria atau preferensi yang diinginkan.

## 📖 Tentang Project

**Sistem Rekomendasi Pemilihan Destinasi Wisata di Pulau Jawa** merupakan aplikasi berbasis web yang bertujuan memberikan kemudahan kepada pengguna dalam mencari informasi dan menentukan destinasi wisata yang sesuai dengan kebutuhan mereka.

Aplikasi ini dikembangkan menggunakan **PHP dengan framework Laravel** serta **MySQL** sebagai sistem pengelolaan basis data. Melalui aplikasi ini, pengguna dapat mencari informasi destinasi wisata dan memperoleh rekomendasi berdasarkan kriteria yang tersedia.

Project ini merupakan salah satu project akademik yang dikerjakan secara berkelompok sebagai penerapan ilmu pemrograman web dan pengelolaan basis data.

## ✨ Fitur Utama

- **Pencarian Destinasi Wisata**  
  Memudahkan pengguna dalam mencari destinasi wisata di wilayah Pulau Jawa.

- **Rekomendasi Destinasi Wisata**  
  Membantu pengguna menemukan pilihan destinasi berdasarkan kriteria atau preferensi yang tersedia.

- **Informasi Destinasi Wisata**  
  Menampilkan informasi mengenai destinasi wisata yang tersedia dalam sistem.

- **Pengelolaan Data Destinasi**  
  Mendukung pengelolaan data destinasi wisata agar informasi di dalam sistem dapat diperbarui.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel | Framework pengembangan aplikasi web |
| MySQL | Sistem manajemen basis data |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan halaman web |

## 📂 Struktur Project

```text
sistem-rekomendasi-wisata/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── vendor/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

*Struktur di atas merupakan gambaran umum struktur project Laravel.*

## ⚙️ Instalasi dan Menjalankan Project

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di lingkungan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/sistem-rekomendasi-wisata.git
```

### 2. Masuk ke Direktori Project

```bash
cd sistem-rekomendasi-wisata
```

### 3. Install Dependency

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi database.

```bash
cp .env.example .env
```

Sesuaikan bagian database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Migrasi Database

```bash
php artisan migrate
```

Jika project menggunakan file SQL atau seeder khusus, sesuaikan proses impor database dengan konfigurasi project.

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 🎯 Tujuan Pengembangan

Project ini dikembangkan untuk:

- Mempermudah pengguna dalam mencari destinasi wisata di Pulau Jawa.
- Menyediakan informasi destinasi wisata dalam satu sistem.
- Membantu proses pemilihan destinasi berdasarkan preferensi pengguna.
- Menerapkan kemampuan pengembangan aplikasi web menggunakan Laravel dan MySQL.

## 👨‍💻 Kontributor

Project ini dikembangkan secara berkelompok sebagai bagian dari project akademik perkuliahan.

**Developer:** Farhan Firmansyah

## 📌 Catatan

Project ini dibuat untuk keperluan pembelajaran dan pengembangan kemampuan di bidang web development, khususnya dalam penggunaan PHP, Laravel, dan MySQL.

---

<p align="center">
  ⭐ Terima kasih telah mengunjungi repository ini!
</p>
