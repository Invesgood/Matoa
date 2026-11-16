# Matoa

Website berbasis AI pendukung layanan Bimbingan dan Konseling (BK) bidang karier. Matoa membantu siswa mengenal minat dan menjelajahi jurusan, tetapi bukan penentu jurusan. Hasil eksplorasi siswa dibahas bersama guru BK sebagai dasar tindak lanjut.

## Fitur

1. Screen reader dan fitur suara (bacakan halaman, perintah suara, mode suara, kontras tinggi, ukuran teks)
2. Asesmen minat bakat (RIASEC, bisa dijawab dengan suara)
3. Bantuan penyusunan RPL bidang karier untuk guru BK
4. Konsultasi karier via chat AI (ketik atau ucapkan)
5. Informasi karier dengan sumber dan tanggal pembaruan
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
git clone <url-repo> matoa
cd matoa
composer run setup
```

Perintah `composer run setup` otomatis:

- memasang dependensi PHP dan JavaScript,
- membuat file `.env` dan kunci aplikasi,
- membuat database MySQL `matoa` beserta tabelnya,
- mengisi data jurusan contoh dan akun demo,
- membangun file CSS dan JS.

Perintah ini aman dijalankan ulang: data yang sudah ada tidak dihapus.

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

Lihat datanya di phpMyAdmin (Laragon: klik **Database**, atau buka http://localhost/phpmyadmin), lalu pilih database `matoa`.

Jika MySQL-mu memakai password (misalnya MySQL/MariaDB di Docker), isi `DB_PASSWORD` di `.env`, lalu jalankan `php artisan migrate --seed`.

### Aktifkan AI

Fitur Konsultasi AI dan penyusunan RPL bisa memakai **Gemini** (bawaan) atau **Claude**. Isi di file `.env`:

```env
AI_PROVIDER=gemini
GEMINI_API_KEY=isi-api-key-gemini
GEMINI_MODEL=gemini-3.6-flash
```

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
| Tampilan | `resources/views/` |
| Fitur suara | `resources/js/` |

Data jurusan di seeder adalah contoh. Periksa setiap entri terhadap sumbernya dan perbarui tanggalnya sebelum digunakan bersama siswa.
