# CARIS AI

Website berbasis AI pendukung layanan Bimbingan dan Konseling (BK) bidang karier. CARIS AI membantu siswa mengenal minat dan menjelajahi jurusan, tetapi bukan penentu jurusan. Hasil eksplorasi siswa dibahas bersama guru BK sebagai dasar tindak lanjut.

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
- Google Chrome atau Microsoft Edge untuk fitur suara

## Instalasi

```bash
git clone <url-repo> caris-ai
cd caris-ai
composer run setup
```

Perintah `composer run setup` otomatis:

- memasang dependensi PHP dan JavaScript,
- membuat file `.env` dan kunci aplikasi,
- membuat database SQLite beserta tabelnya,
- mengisi data jurusan contoh dan akun demo,
- membangun file CSS dan JS.

> Perhatian: menjalankan `composer run setup` lagi akan **mengosongkan database** dan mengisinya ulang dengan data demo.

### Aktifkan AI

Fitur Konsultasi AI dan penyusunan RPL memakai Claude dari Anthropic. Buat API key di [platform.claude.com](https://platform.claude.com/), lalu isi di file `.env`:

```env
ANTHROPIC_API_KEY=isi-api-key-kamu
```

Tanpa API key, fitur lain tetap berjalan; fitur AI hanya menampilkan pesan bahwa AI belum diaktifkan. Jangan pernah meng-commit file `.env`.

## Menjalankan

```bash
php artisan serve
```

Buka http://localhost:8000.

Saat mengembangkan tampilan, gunakan `composer run dev` agar perubahan CSS/JS langsung terlihat.

### Akun demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Siswa | `siswa@caris.test` | `password` |
| Guru BK | `gurubk@caris.test` | `password` |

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
