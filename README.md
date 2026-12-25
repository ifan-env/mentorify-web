# Mentorify Web & API

> Platform web dan REST API marketplace mentoring berbasis Laravel 11 yang menghubungkan murid dan tutor untuk penjadwalan sesi, pembayaran Midtrans, chat real-time, serta kelas online Google Meet otomatis.

![Tech Stack](https://img.shields.io/badge/Stack-Laravel%2011%20%7C%20PHP%208.2-blue)
![Status](https://img.shields.io/badge/Status-Arsip%20Portofolio%20(Server%20Nonaktif)-lightgrey)

## Ringkasan & Permasalahan

> **Pameran Resmi:** **TIF Exhibition Semester Genap 2025/2026** — Program Studi Teknik Informatika, Jurusan Teknologi Informasi, Politeknik Negeri Jember (Tim **CodeMix5Team**).
>
> *"Belajar Lebih Mudah Dengan Mentorify — Temukan mentor terbaik & mulai belajar tanpa batas."*

Mentorify adalah platform digital yang menjembatani jarak antara mentor berpengalaman dengan pelajar maupun individu yang ingin mengembangkan keterampilan akademik, pengembangan profesional, dan eksplorasi keahlian baru melalui antarmuka yang bersih serta navigasi yang intuitif.

Dalam praktiknya, murid sering kali harus melalui alur kerja yang terpecah-pecah: mencari tutor tepercaya, mengecek ketersediaan jadwal, melakukan pembayaran, menyiapkan tautan video call, hingga bertukar ulasan di aplikasi yang berbeda. **mentorify-web** menyatukan seluruh proses tersebut dalam satu backend Laravel 11 yang melayani tiga portal web (halaman landing/materi belajar, ruang kerja tutor, dan panel moderasi admin) sekaligus REST API berbasis Sanctum untuk aplikasi mobile Flutter pendampingnya.

## Fitur Utama

- **Portal Web Berbasis Role & REST API Mobile:** Mendukung alur Admin, Tutor, dan Murid melalui autentikasi sesi Laravel Breeze, Google OAuth (Socialite), verifikasi OTP email, token API Laravel Sanctum, serta jembatan onboarding WebView untuk Flutter.
- **Manajemen Jadwal Tutor & Slot Berulang:** CRUD jadwal mentoring di web dan API mobile dengan filter kalender berdasarkan tanggal/bulan/tahun, proteksi edit/hapus untuk jadwal yang sudah dipesan, serta pembuatan jadwal berulang otomatis selama 4 minggu (`repeat_days`).
- **Dashboard Analitik Tutor:** Merangkum saldo wallet, pendapatan harian/mingguan, progres sesi selesai, jumlah murid unik, jadwal kelas mendatang, dan ringkasan rating pada dashboard web maupun API mobile.
- **Sistem Rating & Ulasan Murid:** Membatasi pemberian ulasan hanya pada booking yang sudah selesai (rating 1–5 bintang beserta komentar), menampilkan distribusi persentase bintang, serta menyediakan filter ulasan berdasarkan mata pelajaran/kelas bagi tutor.
- **Pembayaran & Pembuatan Kelas Video Otomatis:** Mengintegrasikan checkout Midtrans Snap dengan verifikasi tanda tangan webhook SHA-512 dan pembuatan tautan Google Meet otomatis melalui Google Calendar API.
- **Chat Real-Time & Notifikasi Multi-Kanal:** Kanal chat WebSocket privat dengan Laravel Reverb, notifikasi database, push notification Firebase Cloud Messaging (HTTP v1), serta command/job Artisan untuk pengingat penyelesaian kelas.
- **Onboarding Tutor dengan Parsing CV PDF & Moderasi Admin:** Mengekstrak detail profil dari CV PDF yang diunggah (`CvParserService`), mendukung alur persetujuan tutor, pengelolaan wallet/penarikan dana (withdrawal), halaman landing dwibahasa (`id`/`en`), dan pencarian materi belajar.

## Tim Pengembang & Pembagian Peran

Proyek ini dikembangkan oleh **CodeMix5Team** (TIF Exhibition Semester Genap 2025/2026 — JTI Polije) dengan pembagian peran dan fokus kontribusi utama sebagai berikut:

| Nama | Peran | GitHub | Area Kontribusi Utama |
| :--- | :--- | :--- | :--- |
| **Nurul Hidayah** | Ketua Kelompok | `nurulhidayah-sfw` | Dashboard admin & pagination, pengelolaan withdrawal admin, setup notifikasi FCM, serta pembuatan conversation & alur messaging pasca-pembayaran |
| **Achmad Ifan Dwi Septian** | Anggota | `ifan-env` | Manajemen jadwal tutor (`Tutor\ScheduleController`, `Api\tutor\ScheduleController`), dashboard tutor (web & API), modul rating & ulasan, serta sejumlah endpoint REST API |
| **Iqdabil Ikhtar Siera Gynasti** | Anggota | `iqdabil` | UI landing page, halaman materi & search bar, pembaruan tema/navbar, lanjutan fitur chat & logika role, serta integrasi/finalisasi branch |
| **Nur Fitri Romadhani** | Anggota | `Fitri` | Manajemen pengguna & tutor admin (upload CV & alur approval), integrasi Google Meet, API booking/ebook, serta perbaikan schedule & rating |
| **M. Alhafizul Fikri** | Anggota | `HafizFikri22` | UI schedule management, profil & pengaturan tutor, integrasi API Google Calendar, serta penambahan endpoint & controller API |

## Tech Stack

| Lapisan | Teknologi | Fungsi |
| :--- | :--- | :--- |
| **Backend / API** | Laravel 11, PHP 8.2, Sanctum, Socialite, Breeze | Portal web, REST API, OAuth, OTP & autentikasi token |
| **Real-Time & Push** | Laravel Reverb, Laravel Echo, Pusher JS, FCM HTTP v1 | Kanal chat WebSocket privat dan push notification mobile |
| **Frontend** | Blade, Tailwind CSS, Alpine.js, Vite | Halaman landing publik, ruang kerja tutor, dan UI dashboard admin |
| **Database** | MySQL (trigger `AFTER INSERT`, Eloquent / Query Builder) | Penyimpanan relasional untuk pengguna, jadwal, booking, transaksi, wallet, dan ulasan |
| **Integrasi** | Midtrans Snap PHP SDK, Google Calendar/Meet API, Smalot PDF Parser | Pembayaran, pembuatan tautan Google Meet otomatis, dan parsing CV PDF |

## Arsitektur Sistem

```mermaid
flowchart LR
    WebClient[Browser Web - Blade / Alpine.js] -->|Autentikasi Sesi / Blade| Laravel[Backend Laravel 11]
    MobileClient[Aplikasi Mobile Flutter] -->|Sanctum REST API + WebSocket Reverb| Laravel
    Laravel --> DB[(Database MySQL)]
    Laravel -->|Checkout Snap| Midtrans[Payment Gateway Midtrans Snap]
    Midtrans -->|Callback Webhook SHA-512| Laravel
    Laravel --> GMeet[Google OAuth & Calendar/Meet API]
    Laravel --> FCM[Firebase Cloud Messaging v1]
```

## Demo & Visual

> **Status Deployment:** Server live (`mentorify.my.id`) saat ini **sudah dimatikan (decommissioned)**. Repositori ini dipertahankan sebagai arsip portofolio dari kode proyek tim aslinya.

- **Halaman Pameran Resmi:** [TIF Exhibition JTI Polije — Mentorify](https://pameran-jti.polije.ac.id/product/680/mentorify)
- **Video Demo (YouTube):** [Tonton Demo Mentorify](https://www.youtube.com/watch?v=p8fS7NRtdxM)
- **Tangkapan Layar & Poster:**

| Halaman Landing Web | Dashboard Tutor Web |
| :---: | :---: |
| ![Halaman Landing Web](docs/screenshots/web-landing.jpg) | ![Dashboard Tutor Web](docs/screenshots/web-tutor-dashboard.jpg) |

| Dashboard Admin Web | Poster Pameran |
| :---: | :---: |
| ![Dashboard Admin Web](docs/screenshots/web-admin-dashboard.jpg) | ![Poster Pameran](docs/screenshots/poster.jpg) |

## Panduan Setup Lokal

```bash
# 1. Clone repositori
git clone https://github.com/ifan-env/mentorify-web.git
cd mentorify-web

# 2. Konfigurasi variabel environment
cp .env.example .env
# Lengkapi kredensial MySQL, Midtrans, Google, Reverb, dan Firebase di dalam .env

# 3. Install dependensi
composer install
npm install

# 4. Buat application key, jalankan migrasi & seeder, lalu hubungkan storage
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

# 5. Jalankan server lokal (di terminal terpisah)
php artisan serve
php artisan reverb:start
npm run dev
```

> **Catatan Setup:**
> - **MySQL** direkomendasikan daripada SQLite default karena migrasi `2026_04_26_122033_create_wallet_trigger_after_user_insert` menggunakan sintaks trigger `AFTER INSERT` khusus MySQL.
> - `CvParserService`, `GoogleMeetService`, dan `FcmNotificationService` menggunakan paket `smalot/pdfparser`, `google/apiclient`, dan `google/auth` yang saat ini belum tercantum di `composer.json`. Pasang paket tersebut via Composer jika ingin menjalankan integrasi terkait secara lokal.

## Keterbatasan & Rencana Pengembangan

Repositori ini mempertahankan kode tim aslinya sebagai arsip. Beberapa technical debt berikut sengaja didokumentasikan tanpa direfaktor:

1. **Duplikasi Route Admin & Debug Tanpa Autentikasi (`routes/web.php`):** Terdapat duplikasi route `/admin/*` dan `/admin/withdrawals/*` di luar grup middleware `['auth', 'role:admin']`, serta route debug `/test-meet`, `/test-booking-meet/{id}`, dan sisa `dd()` di `WebviewTutorController::handle()`. **Rencana Pengembangan:** Satukan seluruh route admin ke dalam middleware `['auth', 'role:admin']` dan hapus route debug serta pemanggilan `dd()`.
2. **Konkurensi Webhook Pembayaran, Panggilan Eksternal Sinkron & Celah Refund Withdrawal:** `CheckoutController::notificationHandler()` memperbarui status transaksi/wallet tanpa `DB::transaction()` dan row locking (`lockForUpdate()`), memanggil pembuatan Google Meet secara sinkron di dalam webhook, men-hardcode `Config::$isProduction = false`, dan `Admin\WithdrawalController::reject()` belum mengembalikan saldo wallet tutor yang sudah dipotong. **Rencana Pengembangan:** Bungkus mutasi finansial dalam transaksi atomik dengan row lock, pindahkan pembuatan Google Meet ke job queue asinkron, baca `midtrans.is_production` lewat `config()`, dan kembalikan saldo wallet secara atomik saat penarikan ditolak.
3. **Redundansi Query Dashboard, Validasi Bentrok Jadwal & Skalabilitas Agregasi Ulasan:** `Tutor\DashboardController::index()` menjalankan query berulang per request (memanggil helper pendapatan mingguan, murid mingguan, dan rating masing-masing dua kali), `Tutor\ReviewController::getOverviewStats()` memuat semua rating ke memori PHP (`pluck()`) tanpa pagination, dan `ScheduleController` belum memvalidasi bentrok waktu antar slot serta masih memblokir pengeditan jadwal yang hanya memiliki booking berstatus `canceled`. **Rencana Pengembangan:** Gabungkan/cache agregasi dashboard, hitung distribusi bintang melalui `GROUP BY` di SQL, tambahkan pagination ulasan, dan terapkan pengecekan overlap interval (`start_time < existing.end_time AND end_time > existing.start_time`).
4. **Pemanggilan `env()` Langsung & Paket Composer Belum Tercantum:** `CheckoutController` dan `FcmNotificationService` memanggil `env()` langsung di luar `config/` (akan bernilai `null` saat `php artisan config:cache` aktif), serta `smalot/pdfparser`, `google/apiclient`, dan `google/auth` belum tercantum di `composer.json`. **Rencana Pengembangan:** Pindahkan seluruh pembacaan environment ke `config/*.php` dan daftarkan seluruh paket runtime di `composer.json`.
5. **Efek Samping pada `GET /api/my-schedules/{studentId}`:** `Api\BookingController::mySchedules()` memindai dan mengubah seluruh booking `confirmed` yang sudah kedaluwarsa pada setiap request GET. **Rencana Pengembangan:** Pindahkan proses penyelesaian otomatis ke command Artisan terjadwal (`Schedule::command(...)`).
