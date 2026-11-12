<?php

namespace App\Support;

/**
 * Interest inventory based on Holland's RIASEC model.
 *
 * Results describe interest tendencies only. They are a starting point for
 * reflection and a conversation with the guru BK, never a decision.
 */
class RiasecAssessment
{
    /**
     * Answer options, keyed by their score.
     *
     * @var array<int, string>
     */
    public const OPTIONS = [
        0 => 'Tidak sesuai dengan saya',
        1 => 'Agak sesuai dengan saya',
        2 => 'Sangat sesuai dengan saya',
    ];

    /**
     * @var array<string, array{name: string, label: string, description: string}>
     */
    public const TYPES = [
        'R' => [
            'name' => 'Realistic',
            'label' => 'Realistis (praktik & teknik)',
            'description' => 'Senang bekerja dengan tangan, alat, mesin, tanaman, atau hewan. Suka kegiatan nyata yang hasilnya terlihat.',
        ],
        'I' => [
            'name' => 'Investigative',
            'label' => 'Investigatif (meneliti & menganalisis)',
            'description' => 'Senang mengamati, bertanya, memecahkan masalah, dan memahami cara sesuatu bekerja melalui data atau percobaan.',
        ],
        'A' => [
            'name' => 'Artistic',
            'label' => 'Artistik (kreatif & ekspresif)',
            'description' => 'Senang mencipta, berimajinasi, dan mengekspresikan ide lewat seni, tulisan, desain, musik, atau pertunjukan.',
        ],
        'S' => [
            'name' => 'Social',
            'label' => 'Sosial (membantu & mengajar)',
            'description' => 'Senang bekerja bersama orang lain, membantu, mendengarkan, mengajar, atau merawat.',
        ],
        'E' => [
            'name' => 'Enterprising',
            'label' => 'Wirausaha (memimpin & meyakinkan)',
            'description' => 'Senang memimpin, mengambil keputusan, bernegosiasi, berjualan, dan mengelola kegiatan atau usaha.',
        ],
        'C' => [
            'name' => 'Conventional',
            'label' => 'Konvensional (teratur & rinci)',
            'description' => 'Senang bekerja dengan data, angka, dan aturan yang jelas. Teliti, rapi, dan suka keteraturan.',
        ],
    ];

    /**
     * @var array<int, array{type: string, text: string}>
     */
    public const QUESTIONS = [
        1 => ['type' => 'R', 'text' => 'Saya senang memperbaiki barang yang rusak, seperti sepeda atau alat elektronik.'],
        2 => ['type' => 'I', 'text' => 'Saya penasaran mencari tahu mengapa suatu peristiwa alam terjadi.'],
        3 => ['type' => 'A', 'text' => 'Saya senang menggambar, mendesain, atau membuat karya visual.'],
        4 => ['type' => 'S', 'text' => 'Teman sering datang kepada saya untuk bercerita atau meminta saran.'],
        5 => ['type' => 'E', 'text' => 'Saya senang memimpin kelompok saat mengerjakan tugas atau kegiatan.'],
        6 => ['type' => 'C', 'text' => 'Saya senang membuat catatan, jadwal, atau daftar yang rapi.'],
        7 => ['type' => 'R', 'text' => 'Saya lebih suka praktik langsung daripada membaca teori.'],
        8 => ['type' => 'I', 'text' => 'Saya menikmati soal matematika atau sains yang menantang.'],
        9 => ['type' => 'A', 'text' => 'Saya senang menulis cerita, puisi, atau konten kreatif.'],
        10 => ['type' => 'S', 'text' => 'Saya senang mengajari teman yang kesulitan memahami pelajaran.'],
        11 => ['type' => 'E', 'text' => 'Saya tertarik berjualan atau membuat usaha kecil.'],
        12 => ['type' => 'C', 'text' => 'Saya teliti saat memeriksa angka, data, atau dokumen.'],
        13 => ['type' => 'R', 'text' => 'Saya suka kegiatan di luar ruangan seperti berkebun, merawat hewan, atau berkemah.'],
        14 => ['type' => 'I', 'text' => 'Saya senang melakukan percobaan atau penelitian kecil.'],
        15 => ['type' => 'A', 'text' => 'Saya senang bermain musik, bernyanyi, menari, atau berakting.'],
        16 => ['type' => 'S', 'text' => 'Saya peduli pada kesehatan dan kesejahteraan orang di sekitar saya.'],
        17 => ['type' => 'E', 'text' => 'Saya percaya diri berbicara di depan umum untuk meyakinkan orang lain.'],
        18 => ['type' => 'C', 'text' => 'Saya nyaman mengikuti prosedur dan aturan yang jelas.'],
        19 => ['type' => 'R', 'text' => 'Saya tertarik merakit, membangun, atau mengoperasikan mesin.'],
        20 => ['type' => 'I', 'text' => 'Saya senang membaca artikel tentang teknologi, kesehatan, atau penemuan baru.'],
        21 => ['type' => 'A', 'text' => 'Saya suka mencari cara baru dan berbeda untuk mengerjakan sesuatu.'],
        22 => ['type' => 'S', 'text' => 'Saya senang ikut kegiatan sosial atau relawan.'],
        23 => ['type' => 'E', 'text' => 'Saya suka mengatur strategi agar tim saya berhasil atau menang.'],
        24 => ['type' => 'C', 'text' => 'Saya senang mengelola keuangan, misalnya uang kas kelas.'],
        25 => ['type' => 'R', 'text' => 'Saya senang menggunakan alat-alat seperti obeng, gergaji, atau alat dapur.'],
        26 => ['type' => 'I', 'text' => 'Saya suka menganalisis masalah sampai menemukan penyebabnya.'],
        27 => ['type' => 'A', 'text' => 'Saya senang memotret, membuat video, atau mengedit konten.'],
        28 => ['type' => 'S', 'text' => 'Saya mudah memahami perasaan orang lain.'],
        29 => ['type' => 'E', 'text' => 'Saya senang mengambil keputusan dan bertanggung jawab atas hasilnya.'],
        30 => ['type' => 'C', 'text' => 'Saya suka bekerja dengan komputer untuk mengolah data atau tabel.'],
    ];

    /**
     * Total each RIASEC type from answers keyed by question number.
     *
     * @param  array<int|string, int|string>  $answers
     * @return array<string, int>
     */
    public static function score(array $answers): array
    {
        $scores = array_fill_keys(array_keys(self::TYPES), 0);

        foreach (self::QUESTIONS as $number => $question) {
            $scores[$question['type']] += (int) ($answers[$number] ?? 0);
        }

        return $scores;
    }

    /**
     * Three strongest interest codes, ties broken by the standard RIASEC order.
     *
     * @param  array<string, int>  $scores
     */
    public static function topCodes(array $scores): string
    {
        $order = array_flip(array_keys(self::TYPES));

        uksort($scores, function (string $first, string $second) use ($scores, $order): int {
            return [$scores[$second], $order[$first]] <=> [$scores[$first], $order[$second]];
        });

        return implode('', array_slice(array_keys($scores), 0, 3));
    }

    public static function maxScorePerType(): int
    {
        return (int) (count(self::QUESTIONS) / count(self::TYPES)) * max(array_keys(self::OPTIONS));
    }

    /**
     * Human-readable labels for a code string such as "SAI".
     *
     * @return list<string>
     */
    public static function labelsFor(string $codes): array
    {
        return array_map(fn (string $code): string => self::TYPES[$code]['label'] ?? $code, str_split($codes));
    }
}
