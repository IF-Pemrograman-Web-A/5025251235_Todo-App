# E07 — The Surface Realm: Deploy Todo App

**Nama:** Dhanishara Zaschya Putri

**NRP:** 5025251235

**Mata Kuliah:** Pemrograman Web A

**Tugas:** E07 — The Surface Realm

**URL Aplikasi (HTTPS):** `[ISI: https://subdomain-kamu.infinityfreeapp.com]`

---

## 1. Deskripsi Proyek

The Surface Realm merupakan pengembangan lanjutan dari Todo App pada praktikum E06 — The Endpoint of Portals. Pada E06, aplikasi hanya berjalan di server lokal (Laragon). Pada praktikum E07, aplikasi dipublikasikan ke internet sehingga dapat diakses oleh siapa saja melalui URL publik dengan protokol HTTPS.

Aplikasi yang di-deploy terdiri dari tiga bagian: frontend (HTML, CSS, JavaScript), REST API (PHP + PDO) pada `api/todos.php`, dan database MySQL. Aplikasi di-deploy ke shared hosting gratis InfinityFree.

Selain deploy, seluruh kredensial (koneksi database dan API Key) dipindahkan dari kode ke file `.env` yang tidak di-commit ke repository. Repository hanya menyertakan `.env.example` sebagai contoh konfigurasi.

Fitur Personal Todo, Shared Todo, upload gambar, Dark Mode, REST API, dan Progressive Web App dari praktikum sebelumnya tetap dipertahankan.

## 2. Tujuan Praktikum

Tujuan pengerjaan tugas ini adalah:

1. Men-deploy Todo App (frontend, REST API, dan MySQL) ke shared hosting.
2. Memindahkan seluruh kredensial ke file `.env` yang tidak di-commit, dan meng-commit `.env.example` sebagai gantinya.
3. Mengekspor database lokal dan mengimpornya ke server.
4. Membuat aplikasi dapat diakses dari URL publik melalui HTTPS.
5. Menggunakan subdomain gratis dari penyedia hosting.

## 3. Hasil Deployment

| Aspek | Keterangan |
|---|---|
| Penyedia hosting | InfinityFree (shared hosting gratis) |
| URL publik | `[ISI: https://subdomain-kamu.infinityfreeapp.com]` |
| Protokol | HTTPS (SSL gratis dari panel InfinityFree) |
| Database | MySQL pada server InfinityFree, diimpor dari `data.sql` |
| Konfigurasi | File `.env` di server (tidak di-commit) |
| Subdomain | Subdomain gratis dari InfinityFree |

## 4. Teknologi yang Digunakan

| Teknologi | Penggunaan |
|---|---|
| HTML5, CSS3, JavaScript | Antarmuka aplikasi dan pemanggilan REST API menggunakan `fetch`. |
| PHP | REST API, validasi data, autentikasi API Key, dan pembaca file `.env`. |
| MySQL dan PDO | Penyimpanan data Todo dan koneksi database dengan prepared statements. |
| Web App Manifest dan Service Worker | Fitur Progressive Web App. |
| Laragon | Lingkungan pengembangan lokal. |
| InfinityFree | Hosting untuk deployment (PHP, MySQL, File Manager, FTP, SSL gratis). |
| phpMyAdmin | Export database lokal dan import database di server. |
| Postman / Chrome DevTools | Pengujian API, Service Worker, dan HTTPS. |

## 5. Struktur Folder

```text
E07/
├── api/
│   └── todos.php
├── icons/
│   ├── icon-192.png
│   └── icon-512.png
├── uploads/
├── .env.example
├── .gitignore
├── .htaccess
├── README.md
├── config.php
├── content.php
├── data.sql
├── env.php
├── functions.php
├── index.php
├── menubar.php
├── script.js
├── style.css
├── manifest.json
├── service-worker.js
└── offline.html
```

File `.env` dan `.env.server` sengaja **tidak** disertakan di repository.

### Keterangan File

| File/Folder | Fungsi |
|---|---|
| `.env.example` | Contoh konfigurasi (nama variabel tanpa nilai rahasia). Di-commit ke repository. |
| `.env` | Konfigurasi asli (host, nama database, user, password, API Key). **Tidak di-commit.** |
| `.gitignore` | Mengecualikan `.env` dari Git. |
| `.htaccess` | Memblokir akses web ke file `.env` dan mengalihkan HTTP ke HTTPS. |
| `env.php` | Fungsi `loadEnv()` dan `env()` untuk membaca file `.env`. |
| `config.php` | Koneksi database (PDO), session, dan konstanta `API_KEY`, seluruhnya membaca nilai dari `.env`. |
| `api/todos.php` | Endpoint REST API (CRUD, validasi, autentikasi API Key). |
| `index.php`, `menubar.php`, `content.php` | Halaman utama, navigasi, dan kerangka daftar serta detail Todo. |
| `script.js` | Pemanggilan REST API dengan `fetch`, tampilan, Dark Mode, Service Worker, dan tombol Install. |
| `service-worker.js` | Precaching, strategi cache, offline fallback, dan pengecualian request API. |
| `data.sql` | Hasil export database `todo_e04` (struktur dan data) untuk diimpor di server. |
| `uploads/` | Menyimpan gambar yang diunggah pengguna. |
| `manifest.json`, `offline.html`, `icons/`, `style.css` | Aset PWA dan tampilan. |
| `functions.php` | Handler form dari E05 (tidak lagi dipakai antarmuka sejak E06). |

## 6. Konfigurasi Environment (.env)

Seluruh kredensial dipindahkan dari kode ke file `.env`. Isi `.env.example` yang di-commit:

```text
DB_HOST=localhost
DB_NAME=todo_e04
DB_USER=root
DB_PASS=
API_KEY=isi_dengan_key_rahasia
```

Pada server, `.env` diisi dengan data dari panel MySQL Databases InfinityFree. Host database bukan `localhost`, melainkan hostname khusus dari panel, dan nama database serta username memiliki prefix dari hosting.

`env.php` membaca file `.env` dan menyimpannya pada `$_ENV`:

```php
function loadEnv(string $path = __DIR__ . '/.env'): void { ... }
function env(string $key, ?string $default = null): ?string { ... }
```

`config.php` kemudian memakai nilai tersebut:

```php
require_once __DIR__ . '/env.php';
loadEnv();

$host     = env('DB_HOST', '127.0.0.1');
$dbname   = env('DB_NAME');
$username = env('DB_USER');
$password = env('DB_PASS', '');

define('API_KEY', env('API_KEY'));
```

Karena `script.js` membaca API Key dari `window.TODO_APP` yang disiapkan oleh `index.php`, penggantian `API_KEY` pada `.env` server otomatis berlaku juga di frontend tanpa mengubah `script.js`.

## 7. Langkah Deployment

### 7.1. Menyiapkan Kode

1. Membuat `env.php`, `.env`, `.env.example`, `.gitignore`, dan `.htaccess`.
2. Mengubah `config.php` agar membaca nilai dari `.env`.
3. Memperbaiki `script.js`: event tombol hapus diubah dari `submit` menjadi `click`, dan form edit memakai event `submit` dengan parameter `event`.
4. Menaikkan nama cache Service Worker (misalnya `todo-app-v2` menjadi `todo-app-v3`) agar browser memuat `script.js` terbaru.
5. Menguji seluruh fitur di Laragon sebelum deploy.

### 7.2. Mengekspor Database

1. Membuka phpMyAdmin Laragon (`http://localhost/phpmyadmin`, user `root`, password kosong).
2. Memilih database `todo_e04`, tab **Export**, metode **Quick**, format **SQL**.
3. Menyimpan hasilnya sebagai `data.sql`, lalu menghapus baris `CREATE DATABASE` dan `USE` agar dapat diimpor ke database hosting.

### 7.3. Menyiapkan Hosting

1. Mendaftar di InfinityFree dan membuat akun hosting dengan subdomain gratis.
2. Membuat database MySQL pada menu **MySQL Databases**, lalu mencatat hostname, nama database, username, dan password.
3. Membuka phpMyAdmin hosting, tab **Import**, lalu mengimpor `data.sql`.

### 7.4. Mengunggah Aplikasi

1. Membuat file zip berisi isi project (tanpa `.git`, `.env`, `.env.server`, dan file `.sql`).
2. Membuka **File Manager**, masuk ke folder `htdocs`, mengunggah zip, lalu mengekstraknya langsung di `htdocs`.
3. Membuat file `.env` di `htdocs` berisi kredensial dari panel hosting.
4. Memastikan folder `uploads/` tersedia.

### 7.5. Mengaktifkan HTTPS

1. Meminta sertifikat SSL gratis pada menu **Free SSL Certificates** di panel InfinityFree.
2. Setelah sertifikat aktif, mengaktifkan redirect HTTP ke HTTPS di `.htaccess`:

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]
```

3. Memblokir akses web ke file `.env`:

```apache
<FilesMatch "^\.env">
  Require all denied
</FilesMatch>
```

## 8. Pengujian

Pengujian dilakukan pada URL publik melalui HTTPS menggunakan Google Chrome DevTools dan Postman.

### 8.1. Aplikasi Dapat Diakses Lewat HTTPS

**Hasil yang diharapkan:** Halaman Todo terbuka pada URL publik dengan ikon gembok.

**Bukti Pengujian:**

`[Masukkan screenshot halaman aplikasi beserta URL https:// dan ikon gembok]`

### 8.2. CRUD Todo di Server

**Hasil yang diharapkan:** Todo dapat dibuat (termasuk dengan gambar), diubah, dan dihapus tanpa reload halaman.

**Bukti Pengujian:**

`[Masukkan screenshot membuat Todo]`

`[Masukkan screenshot mengubah Todo]`

`[Masukkan screenshot menghapus Todo]`

### 8.3. REST API di Server

**Hasil yang diharapkan:** Request ke `https://[domain]/api/todos.php?scope=shared` dengan header `X-API-Key` yang benar mengembalikan `200 OK`. Tanpa header mengembalikan `401`, dan dengan key yang salah mengembalikan `403`.

**Bukti Pengujian:**

`[Masukkan screenshot Postman GET dengan API Key yang benar (200)]`

`[Masukkan screenshot Postman tanpa API Key (401)]`

`[Masukkan screenshot Postman dengan API Key salah (403)]`

### 8.4. Database di Server

**Hasil yang diharapkan:** Tabel `todos` dan data hasil import tersedia di phpMyAdmin hosting.

**Bukti Pengujian:**

`[Masukkan screenshot phpMyAdmin hosting yang menampilkan tabel todos]`

### 8.5. File `.env` Tidak Dapat Diakses

**Hasil yang diharapkan:** Membuka `https://[domain]/.env` di browser menghasilkan `403 Forbidden`, bukan isi file.

**Bukti Pengujian:**

`[Masukkan screenshot hasil akses /.env]`

### 8.6. Service Worker

**Hasil yang diharapkan:** Service Worker terdaftar pada `DevTools → Application → Service Workers` dan cache dengan nama terbaru tersedia pada Cache Storage.

**Bukti Pengujian:**

`[Masukkan screenshot Service Worker dan Cache Storage]`

### 8.7. Repository Tidak Memuat Kredensial

**Hasil yang diharapkan:** Repository hanya memuat `.env.example`; file `.env` tidak ada.

**Bukti Pengujian:**

`[Masukkan screenshot daftar file repository atau hasil git status]`

## 9. Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| Tombol edit dan hapus todo tidak bekerja | Event di `script.js` salah (hapus memakai `submit`, edit memakai `click` tanpa parameter `event`) | Hapus diganti `click` dengan `preventDefault()`, form edit diganti `submit` dengan parameter `event` |
| "Extract path must be within an htdocs folder" | File zip belum berada di dalam folder `htdocs` | Zip dipindahkan ke `htdocs`, lalu diekstrak dari sana |
| "Konfigurasi .env tidak ditemukan" | File `.env` belum ada di folder yang sama dengan `env.php` | `.env.server` diunggah ke `htdocs` dan diganti namanya menjadi `.env` |
| "Database connection failed." | `[ISI: penyebab sebenarnya, misalnya password, nama database, atau username tidak cocok dengan panel]` | `[ISI: solusi yang berhasil]` |

## 10. Catatan Implementasi

- `.env` dan `.env.server` masuk `.gitignore` dan tidak boleh di-commit. Repository hanya memuat `.env.example`.
- Pada hosting gratis, host database berbeda dari lokal (`localhost` atau `127.0.0.1`), dan nama database serta username memiliki prefix dari penyedia hosting.
- InfinityFree tidak menyediakan akses SSH, sehingga seluruh pengelolaan file dilakukan melalui File Manager atau FTP.
- Service Worker hanya berjalan pada HTTPS, sehingga SSL wajib aktif agar fitur PWA berfungsi di server.
- **Keterbatasan:** API Key tetap dikirim ke browser melalui `window.TODO_APP` sehingga dapat dilihat oleh pengunjung halaman. Pemindahan ke `.env` mencegah key tersimpan di repository, tetapi tidak menyembunyikannya dari klien. Untuk aplikasi sesungguhnya sebaiknya digunakan login dengan token per pengguna.

## 11. Kesimpulan

E07 — The Surface Realm memindahkan Todo App dari lingkungan lokal ke server publik. Aplikasi (frontend, REST API, dan MySQL) di-deploy ke InfinityFree dan dapat diakses lewat HTTPS pada `[ISI: URL publik]`.

Kredensial database dan API Key dipindahkan ke file `.env` yang tidak di-commit, dengan `.env.example` sebagai contoh konfigurasi di repository. Database lokal diekspor dan diimpor ke server, dan akses web ke `.env` diblokir menggunakan `.htaccess`. Dengan demikian aplikasi dapat digunakan secara publik tanpa membuka kredensial di dalam kode.
