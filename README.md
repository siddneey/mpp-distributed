# Sistem Antrean MPP Kota Tangerang

Aplikasi **Sistem Antrean Mal Pelayanan Publik (MPP) Kota Tangerang** merupakan aplikasi berbasis web yang dikembangkan untuk mendukung pengelolaan antrean dan pemantauan pelayanan pada instansi yang tergabung dalam Mal Pelayanan Publik Kota Tangerang.

Aplikasi ini menyediakan layanan pengambilan nomor antrean, pengelolaan pelayanan oleh petugas, pemantauan antrean, serta penyampaian informasi pelayanan kepada masyarakat. Sistem juga menerapkan arsitektur basis data terdistribusi untuk memisahkan pengelolaan data utama, referensi wilayah, dan kalender hari libur.

---

## Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Fitur Aplikasi](#fitur-aplikasi)
- [Alur Pengambilan Antrean](#alur-pengambilan-antrean)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi dan Konfigurasi](#instalasi-dan-konfigurasi)
- [Struktur Basis Data](#struktur-basis-data)
- [Struktur Direktori](#struktur-direktori)
- [Pengujian Koneksi Antarnode](#pengujian-koneksi-antarnode)
- [Deployment](#deployment)
- [Tentang CodeIgniter 4](#tentang-codeigniter-4)

---

## Tentang Aplikasi

Sistem Antrean MPP Kota Tangerang menyediakan beberapa bagian utama yang saling terintegrasi:

1. **Halaman Masyarakat (Kiosk)** – Digunakan masyarakat untuk mengambil nomor antrean berdasarkan jenis antrean, instansi, layanan, dan jadwal pelayanan.
2. **Panel Administrator** – Digunakan untuk mengelola data, konfigurasi, petugas, layanan, serta aktivitas operasional sistem.
3. **Panel Petugas** – Digunakan petugas untuk memantau dan mengelola antrean pada instansi masing-masing.
4. **Display Antrean** – Menampilkan informasi antrean yang sedang dan akan dilayani serta mendukung pemanggilan melalui audio.
5. **Subdisplay Antrean** – Menampilkan informasi antrean berdasarkan kelompok atau grup layanan tanpa pemanggilan audio.

Aplikasi utama menggunakan CodeIgniter 4 dan MySQL. Pengelolaan data tertentu dipisahkan ke dalam beberapa node yang berkomunikasi melalui REST API.

## Fitur Aplikasi

### 1. Pengelolaan Antrean

- Pengambilan nomor antrean melalui halaman kiosk.
- Pengelompokan antrean berdasarkan instansi dan jenis antrean.
- Dukungan antrean biasa dan antrean prioritas.
- Pengelolaan antrean untuk pelayanan langsung dan booking.
- Pemeriksaan ketersediaan kuota sebelum masyarakat memilih instansi.
- Pengaturan jadwal booking mulai dari hari berjalan hingga maksimal satu minggu berikutnya.
- Pengelolaan status dan riwayat pelayanan.
- Pemanggilan antrean dan pemanggilan ulang.
- Pembatasan nomor antrean sesuai konfigurasi sistem.

### 2. Panel Administrator

- Dashboard pemantauan sistem.
- Pengelolaan data instansi.
- Pengelolaan data petugas.
- Pengelolaan profil petugas.
- Pengaturan kelompok dan grup layanan.
- Pengaturan layar display dan subdisplay.
- Pengelolaan hari libur nasional dan hari libur khusus MPP.
- Pengelolaan status hari libur.
- Pemantauan laporan dan aktivitas login pengguna.
- Pengelolaan absensi petugas.

### 3. Panel Petugas

- Pemantauan antrean pada instansi masing-masing.
- Pemanggilan nomor antrean.
- Pemanggilan ulang antrean.
- Pengelolaan proses pelayanan.
- Pemantauan status dan riwayat antrean.
- Pengelolaan kelengkapan profil petugas.

### 4. Display Antrean

- Menampilkan nomor antrean yang sedang dilayani.
- Menampilkan nomor antrean berikutnya.
- Menampilkan informasi instansi dan loket pelayanan.
- Menampilkan informasi antrean berdasarkan kelompok dan grup.
- Mendukung pemanggilan antrean melalui audio.

### 5. Subdisplay Antrean

- Menampilkan informasi antrean berdasarkan grup layanan.
- Menampilkan status pelayanan secara visual.
- Menyediakan tampilan informasi antrean tanpa pemanggilan audio.

### 6. Pengelolaan Data Terdistribusi

- Pemisahan basis data utama dengan basis data referensi.
- Pengelolaan referensi wilayah melalui Node 2.
- Pengelolaan kalender hari libur melalui Node 3.
- Komunikasi antarnode menggunakan REST API.
- Pengujian konektivitas layanan API antarnode.

---

## Alur Pengambilan Antrean

Proses pengambilan nomor antrean melalui kiosk dilakukan secara bertahap agar masyarakat memperoleh nomor antrean sesuai ketersediaan kuota dan kebutuhan pelayanan.

Secara umum, alur pengambilan antrean adalah sebagai berikut:

1. Masyarakat mengakses halaman kiosk.
2. Sistem menampilkan pilihan jenis antrean, seperti antrean biasa, prioritas, atau booking sesuai fitur yang tersedia.
3. Masyarakat memilih jenis antrean atau booking.
4. Sistem memeriksa ketersediaan kuota berdasarkan jenis antrean dan jadwal pelayanan yang dipilih.
5. Apabila kuota tidak tersedia, sistem menampilkan informasi bahwa kuota telah terpenuhi dan proses pengambilan antrean tidak dilanjutkan.
6. Apabila kuota tersedia, masyarakat dapat melanjutkan dengan memilih instansi.
7. Masyarakat memilih layanan yang tersedia pada instansi tersebut.
8. Masyarakat melengkapi data yang diperlukan untuk proses pengambilan antrean.
9. Sistem memvalidasi data dan ketersediaan antrean.
10. Sistem menghasilkan nomor antrean dan menyimpan data pengambilan antrean.
11. Informasi nomor antrean ditampilkan kepada masyarakat.

**Catatan:** Pemeriksaan kuota dilakukan sebelum pemilihan instansi, yaitu setelah masyarakat menentukan jenis antrean atau booking. Dengan demikian, sistem dapat memastikan ketersediaan kuota sebelum masyarakat melanjutkan proses pemilihan instansi.

Untuk booking, masyarakat dapat memilih tanggal pelayanan mulai dari hari berjalan hingga maksimal satu minggu berikutnya, sesuai ketentuan sistem.

---

## Arsitektur Sistem

Aplikasi menerapkan arsitektur basis data terdistribusi yang terdiri dari tiga node. Setiap node memiliki tanggung jawab pengelolaan data yang berbeda.

### 1. Node 1 – Aplikasi Utama

Node 1 merupakan pusat aplikasi Sistem Antrean MPP Kota Tangerang dan menjadi lokasi utama pengelolaan proses bisnis aplikasi.

Komponen yang terdapat pada Node 1:

- Aplikasi utama berbasis CodeIgniter 4.
- Basis data utama `mpp_distributed`.
- Pengelolaan akun administrator dan petugas.
- Pengelolaan profil petugas.
- Pengelolaan instansi dan layanan.
- Pengelolaan antrean dan riwayat pelayanan.
- Pengelolaan konfigurasi aplikasi.
- Integrasi dengan Node 2 dan Node 3 melalui REST API.

Data profil petugas disimpan pada Node 1 karena memiliki keterkaitan langsung dengan data akun petugas yang dikelola pada node tersebut.

### 2. Node 2 – Referensi Wilayah

Node 2 digunakan untuk mengelola data referensi wilayah administratif Indonesia.

Komponen yang terdapat pada Node 2:

- Aplikasi layanan referensi wilayah berbasis CodeIgniter 4.
- Basis data `referensi_wilayah`.
- Data provinsi.
- Data kabupaten atau kota.
- Data kecamatan.
- Data kelurahan atau desa.
- REST API untuk menyediakan data wilayah kepada Node 1.

Node 1 mengambil data referensi wilayah melalui endpoint API yang disediakan oleh Node 2.

### 3. Node 3 – Kalender Hari Libur

Node 3 digunakan untuk mengelola data kalender hari libur yang dapat dimanfaatkan oleh aplikasi utama.

Komponen yang terdapat pada Node 3:

- Aplikasi layanan kalender berbasis CodeIgniter 4.
- Basis data `referensi_kalender`.
- Data hari libur nasional.
- Data cuti bersama.
- Informasi status aktif hari libur.
- REST API untuk menyediakan data kalender kepada Node 1.

Node 1 mengakses data kalender melalui API Node 3 untuk mendukung pengelolaan dan pemeriksaan hari libur pada sistem antrean.

### Diagram Arsitektur

```text
                  NODE 1
        +---------------------------+
        |      Aplikasi Utama       |
        |       CodeIgniter 4       |
        |                           |
        |     Database MySQL        |
        |      mpp_distributed      |
        |                           |
        | - Data pengguna           |
        | - Profil petugas          |
        | - Data instansi           |
        | - Data antrean             |
        | - Data pelayanan          |
        +-------------+-------------+
                      |
             REST API / HTTP
               +------+------+
               |             |
               v             v
       NODE 2                 NODE 3
+-------------------+  +-------------------+
| Referensi Wilayah |  | Kalender Hari     |
| CodeIgniter 4     |  | Libur             |
|                   |  | CodeIgniter 4     |
| Database MySQL    |  |                   |
| referensi_wilayah |  | Database MySQL    |
|                   |  | referensi_kalender|
| - Provinsi        |  | - Hari libur      |
| - Kabupaten/Kota  |  | - Cuti bersama    |
| - Kecamatan       |  | - Status aktif    |
| - Kelurahan/Desa  |  |                   |
+-------------------+  +-------------------+
```

### Mekanisme Komunikasi Antarnode

Komunikasi antara Node 1 dengan Node 2 dan Node 3 dilakukan melalui HTTP REST API.

Node 1 tidak menggunakan koneksi database langsung untuk mengambil data referensi wilayah dan kalender. Sebaliknya, aplikasi utama mengirimkan permintaan HTTP ke endpoint API yang tersedia pada masing-masing node.

Konfigurasi alamat layanan API disimpan pada file `.env` aplikasi utama menggunakan variabel:

```ini
WILAYAH_API_URL = 'http://ALAMAT_NODE_2:8080'
KALENDER_API_URL = 'http://ALAMAT_NODE_3:8080'
```

Ganti alamat tersebut dengan alamat IP atau hostname yang dapat dijangkau dari Node 1.

Endpoint referensi wilayah pada Node 2 meliputi:

| Metode | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/provinsi` | Mengambil daftar provinsi |
| GET | `/api/kabupaten-kota/{id}` | Mengambil kabupaten/kota berdasarkan provinsi |
| GET | `/api/kecamatan/{id}` | Mengambil kecamatan berdasarkan kabupaten/kota |
| GET | `/api/kelurahan-desa/{id}` | Mengambil kelurahan/desa berdasarkan kecamatan |

Endpoint kalender pada Node 3:

| Metode | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/kalender/hari-libur?tahun={tahun}` | Mengambil data hari libur berdasarkan tahun |

Endpoint tersebut digunakan oleh Node 1 untuk memperoleh data dari node terkait.

---

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.2+ | Bahasa pemrograman sisi server |
| CodeIgniter 4 | Framework pengembangan aplikasi web |
| MySQL | Sistem manajemen basis data |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan antarmuka |
| JavaScript | Interaksi dan pengelolaan tampilan dinamis |
| Bootstrap 5 | Framework antarmuka pengguna |
| Fetch API | Komunikasi HTTP dari sisi klien |
| Composer | Dependency manager PHP |
| REST API | Mekanisme komunikasi antarnode |
| cURL / HTTP Client | Komunikasi HTTP dari aplikasi PHP |

---

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memenuhi persyaratan berikut:

| Komponen | Persyaratan |
|---|---|
| PHP | Versi 8.2 atau lebih tinggi |
| Composer | Terinstal |
| MySQL | Versi 8.0 atau kompatibel |
| Web Server | Apache, Nginx, atau server development CodeIgniter |
| PHP Extensions | `intl`, `mbstring`, `mysqli`, `json`, dan `curl` |
| Jaringan | Koneksi antarnode melalui jaringan yang sama atau jaringan yang dapat saling menjangkau |

Setiap node harus memiliki lingkungan PHP, Composer, dan MySQL yang sesuai dengan kebutuhan aplikasi.

---

## Instalasi dan Konfigurasi

Sistem terdiri dari tiga aplikasi yang berjalan pada node berbeda. Oleh karena itu, proses instalasi dan konfigurasi dilakukan pada masing-masing node.

### 1. Clone Repository

Unduh repository aplikasi utama:

```bash
git clone https://github.com/siddneey/mpp-distributed.git
```

Masuk ke direktori project:

```bash
cd <NAMA_FOLDER_PROJECT>
```

Pastikan repository yang digunakan merupakan versi project yang memuat konfigurasi dan fitur terbaru.

### 2. Install Dependencies

Jalankan perintah berikut pada setiap aplikasi CodeIgniter 4:

```bash
composer install
```

Perintah tersebut digunakan untuk memasang dependency berdasarkan konfigurasi `composer.json` dan `composer.lock`.

### 3. Konfigurasi Environment Node 1

Salin file `env` menjadi `.env`:

```bash
cp env .env
```

Pada Windows, file `env` dapat disalin secara manual dan diubah namanya menjadi `.env`.

Contoh konfigurasi aplikasi utama:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = mpp_distributed
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306

WILAYAH_API_URL = 'http://ALAMAT_NODE_2:8080'
KALENDER_API_URL = 'http://ALAMAT_NODE_3:8080'
```

Sesuaikan hostname, nama database, username, password, port, dan alamat API berdasarkan konfigurasi masing-masing perangkat.

**Penting:** Node 1 menggunakan koneksi database utama untuk pengelolaan data aplikasi. Data referensi wilayah dan kalender diakses melalui API Node 2 dan Node 3.

### 4. Konfigurasi Environment Node 2

Node 2 menjalankan aplikasi layanan referensi wilayah secara terpisah.

Sesuaikan file `.env` Node 2 dengan konfigurasi database berikut:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = referensi_wilayah
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan konfigurasi database dengan lingkungan Node 2.

Pastikan endpoint API referensi wilayah dapat diakses dari Node 1.

### 5. Konfigurasi Environment Node 3

Node 3 menjalankan aplikasi layanan kalender hari libur secara terpisah.

Sesuaikan file `.env` Node 3:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = referensi_kalender
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan konfigurasi database dengan lingkungan Node 3.

Pastikan endpoint kalender dapat diakses dari Node 1.

### 6. Membuat Database

Buat database sesuai pembagian tanggung jawab masing-masing node.

**Node 1:**

```sql
CREATE DATABASE mpp_distributed
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

**Node 2:**

```sql
CREATE DATABASE referensi_wilayah
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

**Node 3:**

```sql
CREATE DATABASE referensi_kalender
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 7. Import atau Persiapan Database

Siapkan struktur tabel dan data awal sesuai kebutuhan masing-masing node.

- **Node 1:** Menyediakan tabel untuk data utama aplikasi, termasuk pengguna, profil petugas, instansi, layanan, antrean, dan data operasional lainnya.
- **Node 2:** Menyediakan tabel referensi wilayah administratif.
- **Node 3:** Menyediakan tabel kalender hari libur, termasuk data hari libur nasional dan cuti bersama.

Apabila repository menyediakan file export database, gunakan file tersebut sesuai node dan struktur database yang bersangkutan.

Pastikan nama database, struktur tabel, dan konfigurasi model telah sesuai sebelum aplikasi dijalankan.

### 8. Menjalankan Aplikasi

Jalankan setiap aplikasi pada node masing-masing.

**Node 1 – Aplikasi Utama:**

```bash
php spark serve --host 0.0.0.0 --port 8080
```

**Node 2 – Referensi Wilayah:**

```bash
php spark serve --host 0.0.0.0 --port 8080
```

**Node 3 – Kalender Hari Libur:**

```bash
php spark serve --host 0.0.0.0 --port 8080
```

Pastikan masing-masing aplikasi berjalan pada perangkat dan alamat jaringan yang sesuai. Apabila ketiga node berada pada perangkat berbeda, penggunaan port yang sama tidak menjadi masalah selama alamat IP atau hostname masing-masing berbeda.

---

## Struktur Basis Data

Sistem menggunakan tiga basis data yang dipisahkan berdasarkan tanggung jawab pengelolaan data.

### 1. Database `mpp_distributed` – Node 1

Database utama menyimpan data yang berkaitan dengan proses bisnis Sistem Antrean MPP Kota Tangerang.

Tabel-tabel utama meliputi:

| Nama Tabel | Fungsi |
|---|---|
| `antrean` | Menyimpan data nomor antrean |
| `grup` | Menyimpan pengelompokan layanan |
| `hari_libur` | Menyimpan data hari libur khusus MPP |
| `instansi` | Menyimpan data instansi |
| `ip_akses` | Menyimpan data IP yang diizinkan |
| `kelompok` | Menyimpan konfigurasi kelompok display |
| `kuota_instansi` | Menyimpan kuota layanan instansi |
| `layanan` | Menyimpan jenis layanan instansi |
| `log_user_login` | Menyimpan riwayat aktivitas login |
| `migrations` | Mencatat riwayat migrasi database |
| `profil_petugas` | Menyimpan informasi profil petugas |
| `riwayat_layanan` | Menyimpan riwayat proses pelayanan |
| `riwayat_panggilan` | Menyimpan riwayat pemanggilan antrean |
| `roles` | Menyimpan data hak akses pengguna |
| `sequence_antrean` | Mengelola urutan nomor antrean |
| `status_layar` | Menyimpan data status layar |
| `users` | Menyimpan data akun pengguna |

Tabel `profil_petugas` berada pada Node 1 karena data profil memiliki hubungan dengan akun petugas yang dikelola oleh aplikasi utama.

### 2. Database `referensi_wilayah` – Node 2

Database ini menyimpan data referensi wilayah administratif yang digunakan oleh aplikasi utama.

Data wilayah meliputi:

- Provinsi.
- Kabupaten/kota.
- Kecamatan.
- Kelurahan/desa.

Node 2 menyediakan data tersebut melalui REST API sehingga Node 1 dapat mengambil referensi wilayah tanpa melakukan koneksi langsung ke database Node 2.

### 3. Database `referensi_kalender` – Node 3

Database ini menyimpan data kalender hari libur yang digunakan oleh aplikasi utama.

Salah satu tabel yang digunakan adalah:

| Nama Tabel | Fungsi |
|---|---|
| `kalender_hari_libur` | Menyimpan data hari libur dan cuti bersama |

Tabel `kalender_hari_libur` memiliki atribut yang berkaitan dengan identitas hari libur, tanggal, nama hari libur, jenis, tahun, dan status aktif.

Node 3 menyediakan data kalender melalui endpoint API yang dapat diakses oleh Node 1 berdasarkan tahun yang diminta.

**Catatan:** Daftar tabel di atas merupakan gambaran struktur berdasarkan pembagian fungsi data. Struktur aktual tetap mengikuti file migration dan database yang digunakan pada masing-masing node.

---

## Pengujian Koneksi Antarnode

Pengujian koneksi dilakukan untuk memastikan Node 1 dapat berkomunikasi dengan Node 2 dan Node 3 melalui REST API.

### 1. Pengujian API Node 2

Pastikan aplikasi Node 2 sudah berjalan, kemudian akses endpoint berikut dari Node 1:

```text
http://ALAMAT_NODE_2:8080/api/provinsi
```

Apabila API berhasil diakses, Node 2 akan mengembalikan respons data provinsi dalam format JSON.

Endpoint lain yang dapat diuji:

```text
http://ALAMAT_NODE_2:8080/api/kabupaten-kota/1
```

```text
http://ALAMAT_NODE_2:8080/api/kecamatan/1
```

```text
http://ALAMAT_NODE_2:8080/api/kelurahan-desa/1
```

### 2. Pengujian API Node 3

Pastikan aplikasi Node 3 sudah berjalan, kemudian akses endpoint kalender:

```text
http://ALAMAT_NODE_3:8080/api/kalender/hari-libur?tahun=2026
```

Apabila API berhasil diakses, Node 3 akan mengembalikan data kalender hari libur berdasarkan tahun yang diminta.

### 3. Pengujian dari Node 1

Node 1 menyediakan pengujian koneksi untuk memeriksa layanan yang digunakan dalam arsitektur terdistribusi.

Jalankan perintah berikut melalui terminal aplikasi utama:

```bash
php spark db:test-distributed
```

Pengujian ini digunakan untuk memeriksa:

- Koneksi database utama Node 1.
- Ketersediaan API referensi wilayah Node 2.
- Ketersediaan API kalender Node 3.

Pastikan alamat API pada file `.env` telah dikonfigurasi dengan benar sebelum menjalankan pengujian.

### 4. Pemeriksaan Jaringan

Apabila koneksi antarnode mengalami kegagalan, lakukan pemeriksaan berikut:

1. Pastikan seluruh perangkat berada pada jaringan yang dapat saling berkomunikasi.
2. Pastikan aplikasi pada Node 2 dan Node 3 sedang berjalan.
3. Pastikan alamat IP dan port API telah sesuai.
4. Pastikan firewall tidak memblokir komunikasi antarnode.
5. Pastikan endpoint API telah terdaftar pada konfigurasi routing masing-masing aplikasi.
6. Uji endpoint API menggunakan browser, cURL, atau perangkat pengujian HTTP lainnya.

Contoh pengujian menggunakan cURL:

```bash
curl http://ALAMAT_NODE_2:8080/api/provinsi
```

```bash
curl "http://ALAMAT_NODE_3:8080/api/kalender/hari-libur?tahun=2026"
```

---

## Struktur Direktori

Berikut merupakan gambaran struktur direktori utama aplikasi CodeIgniter 4:

```text
project/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   ├── Filters/
│   ├── Models/
│   ├── Services/
│   └── Views/
│
├── public/
│   ├── assets/
│   └── index.php
│
├── tests/
├── writable/
│
├── .env
├── composer.json
├── composer.lock
├── env
├── spark
└── README.md
```

Struktur tersebut merupakan gambaran umum aplikasi. Setiap node memiliki direktori project CodeIgniter 4 masing-masing dan dapat memiliki controller, model, konfigurasi, serta endpoint API yang berbeda sesuai tanggung jawabnya.

---

## Deployment

Untuk menjalankan aplikasi pada lingkungan server produksi, perhatikan beberapa hal berikut:

1. Pastikan dependency pada setiap node telah terpasang.
2. Sesuaikan konfigurasi `.env` dengan lingkungan server masing-masing.
3. Gunakan `CI_ENVIRONMENT = production` pada lingkungan produksi.
4. Pastikan setiap database berada pada node yang sesuai.
5. Pastikan alamat API Node 2 dan Node 3 dapat dijangkau oleh Node 1.
6. Pastikan layanan HTTP pada setiap node berjalan dengan baik.
7. Pastikan direktori `writable/` memiliki izin akses yang sesuai.
8. Arahkan document root web server ke direktori `public/`, bukan ke direktori utama project.
9. Pastikan konfigurasi firewall mengizinkan komunikasi yang diperlukan antarnode.

### Catatan Keamanan

- Jangan mengunggah file `.env` yang berisi kredensial atau informasi sensitif ke repository publik.
- Jangan membagikan password akun administrator maupun petugas secara terbuka.
- Batasi akses database sesuai kebutuhan setiap node.
- Gunakan konfigurasi keamanan yang sesuai untuk endpoint API.
- Pastikan data pada database export telah diperiksa dan memperoleh izin untuk dibagikan sebelum digunakan pada lingkungan publik.
- Gunakan HTTPS apabila aplikasi diakses melalui jaringan publik.
- Hindari mengekspos layanan database secara langsung apabila komunikasi dapat dilakukan melalui API.

---

## Tentang CodeIgniter 4

Aplikasi ini dikembangkan menggunakan **CodeIgniter 4**, sebuah framework PHP yang mendukung pengembangan aplikasi web melalui pola pengelolaan controller, model, view, routing, database, validation, dan berbagai library pendukung.

Informasi lebih lanjut mengenai framework dapat ditemukan melalui tautan berikut:

- [Website Resmi CodeIgniter](https://codeigniter.com)
- [Dokumentasi CodeIgniter 4](https://codeigniter.com/user_guide/)
- [Repository CodeIgniter 4](https://github.com/codeigniter4/CodeIgniter4)

### Instalasi dan Pembaruan Framework

Project ini menggunakan CodeIgniter 4 yang dikelola melalui Composer.

Untuk memasang dependency pada project yang sudah tersedia, gunakan:

```bash
composer install
```

Apabila ingin memperbarui dependency, jalankan:

```bash
composer update
```

Sebelum melakukan pembaruan, periksa terlebih dahulu release notes CodeIgniter 4 untuk mengetahui perubahan yang mungkin memengaruhi aplikasi, khususnya pada direktori `app/`.

### Konfigurasi `index.php`

Pada CodeIgniter 4, file `index.php` berada di dalam direktori `public/`, bukan pada direktori utama project.

Penempatan ini bertujuan untuk meningkatkan keamanan dan memisahkan file yang dapat diakses melalui web dari komponen internal aplikasi.

Oleh karena itu, konfigurasi web server harus diarahkan ke direktori `public/` dan tidak langsung ke direktori utama project.

### Server Requirements

CodeIgniter 4 membutuhkan PHP versi 8.2 atau lebih tinggi beserta ekstensi yang sesuai.

Ekstensi yang dibutuhkan antara lain:

- `intl`
- `mbstring`
- `json`
- `mysqli` untuk penggunaan database MySQL
- `curl` apabila menggunakan fitur HTTP CURLRequest

Untuk informasi persyaratan dan panduan lebih lengkap, silakan merujuk pada [CodeIgniter 4 User Guide](https://codeigniter.com/user_guide/).

---

**Sistem Antrean MPP Kota Tangerang**