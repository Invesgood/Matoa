<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Starter career information. Guru BK should review each entry against its source and update the date.
 */
class CareerSeeder extends Seeder
{
    private const ONET = ['O*NET OnLine (profil minat RIASEC per pekerjaan)', 'https://www.onetonline.org/'];

    private const PDDIKTI = ['PDDikti Kemdiktisaintek (data program studi)', 'https://pddikti.kemdiktisaintek.go.id/'];

    private const SNPMB = ['Portal SNPMB (seleksi masuk PTN)', 'https://snpmb.id/'];

    public function run(): void
    {
        $reviewedAt = '2026-11-12';

        $careers = [
            ['Teknik Informatika', 'Sains dan Teknologi', 'IRC',
                'Mempelajari cara merancang, membangun, dan memelihara perangkat lunak serta sistem komputer.',
                'Pemrograman, algoritma dan struktur data, basis data, jaringan komputer, kecerdasan buatan, rekayasa perangkat lunak.',
                'Matematika, Informatika, Fisika, Bahasa Inggris.',
                'Pengembang perangkat lunak, analis data, administrator jaringan, spesialis keamanan siber, peneliti AI.',
                'Berpikir logis, tekun memecahkan masalah, belajar mandiri, kerja tim.', self::PDDIKTI],
            ['Kedokteran', 'Kesehatan', 'ISR',
                'Mempelajari tubuh manusia, penyakit, serta cara mencegah, mendiagnosis, dan mengobatinya.',
                'Anatomi, fisiologi, biokimia, farmakologi, patologi, keterampilan klinis, etika kedokteran.',
                'Biologi, Kimia, Fisika, Matematika.',
                'Dokter umum, dokter spesialis (melalui pendidikan lanjutan), peneliti kesehatan, dosen.',
                'Empati, ketelitian, daya tahan belajar jangka panjang, komunikasi dengan pasien.', self::ONET],
            ['Keperawatan', 'Kesehatan', 'SIR',
                'Mempelajari asuhan dan perawatan pasien untuk menjaga dan memulihkan kesehatan.',
                'Dasar keperawatan, keperawatan medikal bedah, keperawatan anak dan maternitas, komunikasi terapeutik.',
                'Biologi, Kimia, Bahasa Indonesia.',
                'Perawat rumah sakit, perawat komunitas, perawat sekolah, pendidik kesehatan.',
                'Kepedulian, kesabaran, ketelitian, kerja di bawah tekanan.', self::ONET],
            ['Psikologi', 'Sosial dan Humaniora', 'SIA',
                'Mempelajari perilaku dan proses mental manusia serta penerapannya dalam kehidupan.',
                'Psikologi perkembangan, psikologi sosial, psikologi pendidikan, statistik, metode penelitian, asesmen psikologi.',
                'Biologi, Sosiologi, Matematika, Bahasa Indonesia.',
                'Psikolog (melalui profesi), staf SDM, peneliti, konselor, fasilitator pelatihan.',
                'Mendengarkan aktif, empati, berpikir analitis, menjaga kerahasiaan.', self::ONET],
            ['Bimbingan dan Konseling', 'Pendidikan', 'SAE',
                'Menyiapkan tenaga pendidik yang membantu perkembangan pribadi, sosial, belajar, dan karier peserta didik.',
                'Teori konseling, asesmen BK, layanan karier, konseling kelompok, perkembangan peserta didik.',
                'Bahasa Indonesia, Sosiologi, Biologi.',
                'Guru BK, konselor sekolah, konselor karier, fasilitator pengembangan diri.',
                'Empati, komunikasi, kepemimpinan, etika.', self::PDDIKTI],
            ['Desain Komunikasi Visual', 'Seni dan Desain', 'AER',
                'Mempelajari cara menyampaikan pesan melalui gambar, tipografi, warna, dan media digital.',
                'Tipografi, ilustrasi, fotografi, desain grafis, branding, desain antarmuka, animasi.',
                'Seni Budaya, Bahasa Indonesia, Informatika.',
                'Desainer grafis, ilustrator, desainer UI/UX, art director, kreator konten.',
                'Kreativitas, kepekaan visual, menerima masukan, manajemen waktu.', self::ONET],
            ['Ilmu Komunikasi', 'Sosial dan Humaniora', 'EAS',
                'Mempelajari proses penyampaian pesan antarindividu, organisasi, dan media massa.',
                'Jurnalistik, hubungan masyarakat, periklanan, komunikasi digital, penelitian komunikasi.',
                'Bahasa Indonesia, Bahasa Inggris, Sosiologi.',
                'Jurnalis, praktisi humas, content strategist, penyiar, staf pemasaran digital.',
                'Berbicara dan menulis, percaya diri, membangun relasi, berpikir kritis.', self::PDDIKTI],
            ['Manajemen', 'Ekonomi dan Bisnis', 'ECS',
                'Mempelajari cara merencanakan, mengorganisasi, dan mengendalikan sumber daya organisasi atau usaha.',
                'Manajemen pemasaran, keuangan, sumber daya manusia, operasional, kewirausahaan.',
                'Ekonomi, Matematika, Bahasa Inggris.',
                'Manajer, wirausahawan, staf pemasaran, analis bisnis, staf SDM.',
                'Kepemimpinan, pengambilan keputusan, komunikasi, kerja tim.', self::PDDIKTI],
            ['Akuntansi', 'Ekonomi dan Bisnis', 'CEI',
                'Mempelajari pencatatan, pelaporan, dan analisis informasi keuangan.',
                'Akuntansi keuangan, perpajakan, auditing, akuntansi biaya, sistem informasi akuntansi.',
                'Ekonomi, Matematika.',
                'Akuntan, auditor, konsultan pajak, analis keuangan.',
                'Ketelitian, kejujuran, analisis angka, mengikuti standar.', self::ONET],
            ['Teknik Sipil', 'Sains dan Teknologi', 'RIC',
                'Mempelajari perencanaan, perancangan, dan pembangunan infrastruktur seperti gedung, jalan, dan jembatan.',
                'Mekanika struktur, mekanika tanah, hidrologi, manajemen konstruksi, menggambar teknik.',
                'Matematika, Fisika.',
                'Insinyur sipil, pengawas konstruksi, perencana struktur, konsultan proyek.',
                'Analisis, ketelitian, kerja lapangan, koordinasi tim.', self::ONET],
            ['Pendidikan Guru Sekolah Dasar', 'Pendidikan', 'SAC',
                'Menyiapkan guru yang mengajar dan mendampingi anak usia sekolah dasar.',
                'Psikologi perkembangan anak, pembelajaran tematik, media pembelajaran, asesmen, pendidikan inklusif.',
                'Bahasa Indonesia, Matematika, IPA, IPS.',
                'Guru SD, pengembang kurikulum, pendidik di lembaga nonformal.',
                'Kesabaran, kreativitas, komunikasi dengan anak, pengelolaan kelas.', self::PDDIKTI],
            ['Hukum', 'Sosial dan Humaniora', 'ESI',
                'Mempelajari aturan hukum, sistem peradilan, dan penerapannya dalam masyarakat.',
                'Hukum pidana, hukum perdata, hukum tata negara, hukum bisnis, praktik peradilan.',
                'PPKn, Bahasa Indonesia, Sosiologi, Sejarah.',
                'Advokat, notaris (melalui pendidikan lanjutan), hakim, jaksa, legal officer.',
                'Argumentasi, membaca teliti, integritas, berbicara di depan umum.', self::SNPMB],
            ['Agroteknologi', 'Pertanian', 'RIE',
                'Mempelajari teknologi budidaya tanaman untuk meningkatkan hasil pertanian secara berkelanjutan.',
                'Ilmu tanah, budidaya tanaman, perlindungan tanaman, bioteknologi pertanian, agribisnis.',
                'Biologi, Kimia, Geografi.',
                'Penyuluh pertanian, peneliti, pengusaha agribisnis, konsultan perkebunan.',
                'Suka kerja lapangan, ketekunan, observasi, kewirausahaan.', self::PDDIKTI],
            ['Sastra Inggris', 'Sosial dan Humaniora', 'ASI',
                'Mempelajari bahasa, sastra, dan budaya berbahasa Inggris.',
                'Linguistik, analisis karya sastra, penerjemahan, penulisan kreatif, budaya.',
                'Bahasa Inggris, Bahasa Indonesia.',
                'Penerjemah, penulis, editor, pengajar bahasa, staf hubungan internasional.',
                'Kecintaan membaca, kepekaan bahasa, menulis, pemahaman lintas budaya.', self::PDDIKTI],
            ['Farmasi', 'Kesehatan', 'ICR',
                'Mempelajari obat-obatan, mulai dari bahan, cara pembuatan, hingga penggunaannya yang aman bagi pasien.',
                'Kimia farmasi, farmakologi, teknologi sediaan obat, farmakognosi (obat bahan alam), farmasi klinis.',
                'Kimia, Biologi, Matematika.',
                'Apoteker (melalui profesi), peneliti obat, staf industri farmasi, pengawas mutu obat dan makanan.',
                'Ketelitian, kerja laboratorium, tanggung jawab, mengikuti prosedur.', self::ONET],
            ['Arsitektur', 'Seni dan Desain', 'AIR',
                'Mempelajari perancangan bangunan dan ruang yang indah, aman, nyaman, dan sesuai lingkungannya.',
                'Studio perancangan, sejarah arsitektur, struktur bangunan, gambar teknik, arsitektur berkelanjutan.',
                'Matematika, Fisika, Seni Budaya.',
                'Arsitek, desainer interior, perencana kota, konsultan bangunan, visualisator 3D.',
                'Imajinasi ruang, menggambar, berpikir kreatif sekaligus teknis, tahan begadang menyelesaikan tugas.', self::ONET],
            ['Teknik Mesin', 'Sains dan Teknologi', 'RIE',
                'Mempelajari perancangan, pembuatan, dan perawatan mesin serta sistem mekanik.',
                'Mekanika, termodinamika, mekanika fluida, perancangan mesin, proses manufaktur, otomasi.',
                'Matematika, Fisika.',
                'Insinyur mesin, engineer manufaktur, teknisi otomotif, perancang produk, staf perawatan pabrik.',
                'Senang mengutak-atik alat, berpikir sistematis, ketelitian, kerja tim.', self::ONET],
            ['Sistem Informasi', 'Sains dan Teknologi', 'CIE',
                'Mempelajari cara memadukan teknologi informasi dengan kebutuhan organisasi dan bisnis.',
                'Analisis dan perancangan sistem, basis data, manajemen proyek TI, analitik bisnis, e-bisnis.',
                'Matematika, Informatika, Ekonomi.',
                'Analis sistem, analis data, konsultan TI, manajer proyek TI, staf ERP.',
                'Keteraturan, komunikasi, memahami proses bisnis, berpikir logis.', self::PDDIKTI],
            ['Hubungan Internasional', 'Sosial dan Humaniora', 'ESA',
                'Mempelajari hubungan antarnegara, organisasi internasional, dan isu-isu global.',
                'Politik internasional, diplomasi, ekonomi politik internasional, hukum internasional, studi kawasan.',
                'Bahasa Inggris, Sejarah, Sosiologi, PPKn.',
                'Diplomat, staf organisasi internasional, analis kebijakan, jurnalis internasional, staf LSM.',
                'Bernegosiasi, berbahasa asing, berpikir kritis, mengikuti berita dunia.', self::SNPMB],
            ['Pariwisata', 'Ekonomi dan Bisnis', 'ESR',
                'Mempelajari pengelolaan destinasi wisata, perhotelan, dan layanan perjalanan.',
                'Manajemen destinasi, perhotelan, usaha perjalanan wisata, pemasaran pariwisata, pariwisata berkelanjutan.',
                'Bahasa Inggris, Geografi, Ekonomi.',
                'Pengelola hotel atau resor, perencana perjalanan, pemandu wisata, penyelenggara acara, pengusaha wisata.',
                'Ramah melayani, berbahasa asing, kreatif, mudah beradaptasi.', self::PDDIKTI],
        ];

        foreach ($careers as [$name, $field, $codes, $summary, $topics, $subjects, $prospects, $skills, [$sourceName, $sourceUrl]]) {
            // firstOrCreate: re-running the seeder adds missing careers but never overwrites
            // what guru BK has edited in the app.
            Career::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'field' => $field,
                'riasec_codes' => $codes,
                'summary' => $summary,
                'study_topics' => $topics,
                'supporting_subjects' => $subjects,
                'career_prospects' => $prospects,
                'skills_needed' => $skills,
                'source_name' => $sourceName,
                'source_url' => $sourceUrl,
                'source_updated_at' => $reviewedAt,
            ]);
        }
    }
}
