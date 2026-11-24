# Nexa

Website berbasis AI pendukung layanan Bimbingan dan Konseling (BK) bidang karier. Nexa membantu siswa mengenal minat dan menjelajahi jurusan, tetapi bukan penentu jurusan. Hasil eksplorasi siswa dibahas bersama guru BK sebagai dasar tindak lanjut.

## Fitur

1. Screen reader dan fitur suara (bacakan halaman, perintah suara, mode suara, kontras tinggi, ukuran teks)
2. Asesmen minat bakat (RIASEC, bisa dijawab dengan suara)
3. Bantuan penyusunan RPL bidang karier untuk guru BK
4. Konsultasi karier via chat AI (ketik atau ucapkan)
5. Informasi karier dengan sumber dan tanggal pembaruan (guru BK bisa menambah dan menyunting jurusan)
6. Perbandingan alternatif jurusan tanpa peringkat mutlak
7. Rujukan ke guru BK/konselor

## Kebutuhan

- PHP 8.3 atau lebih baru dan Composer ([php.new](https://php.new) memasang keduanya sekaligus)
- Node.js 20 atau lebih baru dan npm
- MySQL atau MariaDB (misalnya dari Laragon atau Docker), dengan phpMyAdmin untuk melihat datanya
- Google Chrome atau Microsoft Edge untuk fitur suara

## Instalasi

1. Nyalakan MySQL. Di Laragon cukup tekan **Start All**.
2. Jalankan:

```bash
git clone <url-repo> nexa
cd nexa
composer run setup
```

Perintah `composer run setup` otomatis:

- memasang dependensi PHP dan JavaScript,
- membuat file `.env` dan kunci aplikasi,
- membuat database MySQL `matoa` beserta tabelnya,
- mengisi data jurusan contoh dan akun demo,
- membangun file CSS dan JS.

Perintah ini aman dijalankan ulang: data yang sudah ada tidak dihapus.

### Setelah `git pull`

Setiap kali mengambil perubahan terbaru dari teman, jalankan:

```bash
git pull
composer install
npm install
php artisan migrate
php artisan db:seed --class=CareerSeeder
npm run build
```

- `migrate` menambahkan tabel atau kolom baru (misalnya kolom nama sekolah di RPL). Tanpa ini, beberapa halaman bisa error.
- `db:seed --class=CareerSeeder` menambahkan jurusan baru. Jurusan yang sudah disunting guru BK di aplikasi tidak akan ditimpa.
- Kalau `git pull` menolak karena ada perubahan lokal, simpan dulu dengan `git stash`, lalu `git pull`, lalu `git stash pop`.

### Database

Pengaturan bawaan di `.env` mengikuti Laragon, jadi tidak perlu diubah:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=matoa
DB_USERNAME=root
DB_PASSWORD=
```

Lihat datanya di phpMyAdmin (Laragon: klik **Database**, atau buka http://localhost/phpmyadmin), lalu pilih database `matoa`. (Nama database tetap `matoa` dari nama lama aplikasi, supaya database yang sudah ada tidak perlu dibuat ulang.)

Jika MySQL-mu memakai password (misalnya MySQL/MariaDB di Docker), isi `DB_PASSWORD` di `.env`, lalu jalankan `php artisan migrate --seed`. Kalau database `matoa` belum ada, Laravel akan menawarkan untuk membuatkannya: jawab `yes`.

Mau memakai SQLite (tanpa server database)? Cukup ganti `DB_CONNECTION=sqlite`; baris `DB_*` lainnya diabaikan.

### Aktifkan AI

Fitur Konsultasi AI dan penyusunan RPL bisa memakai **Gemini** (bawaan) atau **Claude**. Isi di file `.env`:

```env
AI_PROVIDER=gemini
GEMINI_API_KEY=isi-api-key-gemini
GEMINI_MODEL=gemini-3.5-flash-lite
GEMINI_FALLBACK_MODEL=gemini-3.1-flash-lite
```

Jika model utama sedang penuh atau lambat (lebih dari 15 detik), Nexa otomatis memakai model cadangan `GEMINI_FALLBACK_MODEL`. Model "flash-lite" biasanya paling cepat dan paling jarang penuh.

API key Gemini dibuat di [Google AI Studio](https://aistudio.google.com/). Untuk memakai Claude, ganti `AI_PROVIDER=anthropic` lalu isi `ANTHROPIC_API_KEY` dan `ANTHROPIC_MODEL`.

Setelah mengubah `.env`, jalankan `php artisan config:clear`. Tanpa API key, fitur lain tetap berjalan; fitur AI hanya menampilkan pesan bahwa AI belum diaktifkan. Jangan pernah meng-commit file `.env`.

## Menjalankan

```bash
php artisan serve
```

Buka http://localhost:8000.

Saat mengembangkan tampilan, gunakan `composer run dev` agar perubahan CSS/JS langsung terlihat.

### Akun demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Siswa | `siswa@matoa.test` | `password` |
| Guru BK | `gurubk@matoa.test` | `password` |
| Guru BK | `gurubk2@matoa.test` | `password` |

Siswa baru bisa mendaftar sendiri di halaman Daftar. Akun guru BK dibuat oleh sekolah (lihat `database/seeders/DatabaseSeeder.php`).

### Membagikan lewat ngrok

```bash
npm run build
php artisan serve
ngrok http 8000
```

Jangan memakai `composer run dev` saat membagikan lewat ngrok, karena CSS/JS akan dimuat dari `localhost:5173` yang tidak bisa dijangkau perangkat lain.

Sebelum membagikan link ngrok, ubah `APP_DEBUG=false` di `.env` lalu jalankan `php artisan config:clear`. Kalau `true`, halaman error menampilkan detail kode dan konfigurasi server kepada siapa pun yang membuka link. Ingat juga bahwa akun demo memakai kata sandi `password`, jadi jangan isi dengan data siswa sungguhan.

Fitur mikrofon di HP hanya berjalan lewat alamat **https** (link ngrok), bukan `http://192.168...`.

## Deploy ke production (Docker)

Aplikasi berjalan di container Docker; database MariaDB/MySQL berjalan di server sebagai layanan systemd.

1. Di server, buat database dan user khusus (bukan root), lalu izinkan sambungan dari jaringan Docker (`bind-address`, user `'nexa'@'172.%'`).
2. Salin project ke server, lalu buat `.env` produksi di samping `docker-compose.yml`:

```env
APP_NAME=Nexa
APP_ENV=production
APP_DEBUG=false
APP_KEY=           # isi dengan: docker run --rm nexa:latest php artisan key:generate --show
APP_URL=https://alamat-web-kamu
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=host.docker.internal
DB_PORT=3306
DB_DATABASE=nexa
DB_USERNAME=nexa
DB_PASSWORD=kata-sandi-kuat

GEMINI_API_KEY=...
```

3. Jalankan:

```bash
chmod 600 .env
docker compose up -d --build
docker compose exec nexa php artisan migrate --force
docker compose exec nexa php artisan db:seed --force      # 20 jurusan (tanpa akun demo di production)
docker compose exec nexa php artisan nexa:guru-baru        # buat akun guru BK
```

- `.env` tidak pernah masuk ke image (`.dockerignore`); isinya diberikan saat container berjalan.
- Setelah mengubah `.env`, cukup `docker compose up -d` (cache konfigurasi dibuat ulang otomatis saat container mulai).
- Update aplikasi: `git pull`, `docker compose up -d --build`, lalu `docker compose exec nexa php artisan migrate --force`.
- Log: `docker compose logs -f nexa`.
- Server berarsitektur amd64 (kebanyakan VPS). Jika image dibangun di Mac Apple Silicon lalu dikirim ke server, bangun dengan `docker buildx build --platform linux/amd64 -t nexa:latest .`.

## Menjalankan test

```bash
php artisan test
```

## Struktur kode

| Bagian | Lokasi |
| --- | --- |
| Routes | `routes/web.php` |
| Controller | `app/Http/Controllers/` |
| Integrasi AI dan prompt | `app/Services/CareerAssistant.php` |
| Soal dan skor asesmen | `app/Support/RiasecAssessment.php` |
| Model dan migrasi | `app/Models/`, `database/migrations/` |
| Data jurusan contoh | `database/seeders/CareerSeeder.php` |
| Batas permintaan (rate limit) | `app/Providers/AppServiceProvider.php` |
| Pesan validasi bahasa Indonesia | `lang/id/validation.php` |
| Halaman error | `resources/views/errors/` |
| Tampilan | `resources/views/` |
| Fitur suara | `resources/js/` |

Data jurusan di seeder adalah contoh. Guru BK sebaiknya memeriksa setiap jurusan terhadap sumbernya lewat menu **Informasi Karier → buka jurusan → Sunting**, lalu memperbarui tanggal pembaruannya sebelum digunakan bersama siswa.
