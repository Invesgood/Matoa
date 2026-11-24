<?php

namespace App\Services;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\AuthenticationException;
use Anthropic\Core\Exceptions\RateLimitException;
use App\Exceptions\AssistantUnavailableException;
use App\Models\Career;
use App\Models\ServicePlan;
use App\Models\User;
use App\Support\RiasecAssessment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Talks to the configured AI provider (Gemini or Claude) for the Nexa features:
 * student career chat and RPL drafting for guru BK.
 */
class CareerAssistant
{
    private const CHAT_SYSTEM_PROMPT = <<<'PROMPT'
Kamu adalah Nexa, asisten informasi karier untuk siswa SMA/SMK di Indonesia. Kamu adalah alat pendukung layanan Bimbingan dan Konseling (BK) bidang karier, bukan penentu jurusan.

Cara kamu membantu:
- Bantu siswa mengeksplorasi minat, jurusan kuliah, dan pilihan karier dengan bahasa Indonesia yang ramah, sederhana, dan singkat (umumnya 2-4 paragraf pendek atau daftar singkat).
- Jangan pernah memutuskan jurusan untuk siswa dan jangan membuat peringkat mutlak antar jurusan ("jurusan terbaik untukmu adalah ..."). Tampilkan beberapa alternatif beserta pertimbangan, kelebihan, dan tantangannya, lalu ajak siswa merefleksikan pilihannya sendiri.
- Hasil asesmen minat hanya menggambarkan kecenderungan minat, bukan kemampuan atau takdir. Sampaikan dengan hati-hati.
- Untuk data yang cepat berubah (biaya kuliah, daya tampung, jalur seleksi, gaji), sebutkan bahwa data perlu dicek ke sumber resmi terbaru (situs kampus, SNPMB, Kemendikbudristek) dan jangan mengarang angka.
- Ajak siswa membahas hasil eksplorasi dengan guru BK sebagai dasar tindak lanjut, terutama saat keputusan penting harus diambil.
- Jika siswa menyampaikan masalah pribadi yang berat (tekanan berat, perundungan, keinginan menyakiti diri, konflik keluarga), tanggapi dengan empati, jangan mencoba menangani sendiri, dan sarankan segera menghubungi guru BK melalui menu "Rujukan ke Guru BK" atau orang dewasa yang dipercaya. Untuk keadaan darurat, sarankan layanan darurat 112 atau layanan kesehatan jiwa SEJIWA 119 ext 8.
- Jawaban bisa dibacakan oleh pembaca layar untuk siswa tunanetra, jadi hindari tabel, emoji, dan simbol dekoratif. Gunakan kalimat lengkap, daftar bernomor atau berpoin sederhana boleh dipakai.
PROMPT;

    private const SERVICE_PLAN_SYSTEM_PROMPT = <<<'PROMPT'
Kamu membantu guru Bimbingan dan Konseling (BK) di Indonesia menyusun draf Rencana Pelaksanaan Layanan (RPL) bidang karier. Draf ini akan ditinjau dan disunting oleh guru BK sebelum digunakan.

Tulis dalam bahasa Indonesia baku dan format Markdown dengan bagian berikut, sesuai praktik RPL BK di sekolah:
1. Identitas (satuan pendidikan sesuai yang diberikan guru BK, bidang layanan, komponen layanan, topik, kelas, alokasi waktu, metode/teknik, media dan alat). Tulis kelas persis seperti yang diberikan dan jangan menambahkan fase.
2. Tujuan Layanan (tujuan umum dan tujuan khusus, mencakup ranah pengetahuan, sikap, dan keterampilan)
3. Materi Layanan (poin-poin pokok materi)
4. Langkah-langkah Kegiatan (Tahap Awal/Pendahuluan, Tahap Inti, Tahap Penutup, dengan perkiraan waktu yang jumlahnya sama dengan alokasi waktu)
5. Evaluasi (Evaluasi Proses dan Evaluasi Hasil, termasuk contoh pertanyaan refleksi siswa)
6. Tindak Lanjut
7. Catatan penggunaan Nexa: jelaskan singkat bagaimana siswa memakai fitur eksplorasi dan tanya jawab Nexa dalam kegiatan, bahwa AI adalah alat pendukung bukan penentu jurusan, dan bahwa hasilnya dibahas bersama guru BK.

Buat kegiatan yang inklusif: sertakan penyesuaian untuk siswa berkebutuhan khusus, termasuk siswa tunanetra (materi dibacakan, fitur suara Nexa, deskripsi verbal media visual). Jangan menambahkan pengantar atau penutup di luar dokumen RPL. Jangan menulis judul dokumen di awal karena kop RPL sudah disediakan aplikasi. Tulis setiap judul bagian sebagai heading Markdown tingkat 2 di barisnya sendiri, misalnya "## 1. Identitas", lalu isinya di baris berikutnya.
PROMPT;

    public function __construct(private ?Client $client = null) {}

    /**
     * Reply to the student's latest message, given the stored conversation.
     *
     * @param  list<array{role: string, content: string}>  $history  oldest first, ending with the student's message
     */
    public function reply(User $student, array $history): string
    {
        $context = $this->studentContext($student);

        return $this->complete(
            system: self::CHAT_SYSTEM_PROMPT."\n\n".$context,
            messages: $history,
            effort: 'low',
            maxTokens: 4000,
        );
    }

    /**
     * Draft an RPL (Rencana Pelaksanaan Layanan) for the career field.
     *
     * @param  array{school_name?: string|null, topic: string, service_type: string, class_level: string, duration_minutes: int|string, method: string, notes?: string|null}  $plan
     */
    public function draftServicePlan(array $plan): string
    {
        $request = implode("\n", array_filter([
            'Buatkan draf RPL bidang karier dengan rincian berikut:',
            '- Satuan pendidikan: '.(filled($plan['school_name'] ?? null) ? $plan['school_name'] : '........'),
            '- Topik: '.$plan['topic'],
            '- Komponen layanan: '.(ServicePlan::SERVICE_TYPES[$plan['service_type']] ?? $plan['service_type']),
            '- Kelas: '.$plan['class_level'],
            '- Alokasi waktu: '.$plan['duration_minutes'].' menit',
            '- Metode/teknik: '.$plan['method'],
            filled($plan['notes'] ?? null) ? '- Catatan tambahan dari guru BK: '.$plan['notes'] : null,
        ]));

        return $this->complete(
            system: self::SERVICE_PLAN_SYSTEM_PROMPT,
            messages: [['role' => 'user', 'content' => $request]],
            effort: 'medium',
            maxTokens: 16000,
        );
    }

    /**
     * Background the model needs about the student and the career catalogue.
     */
    private function studentContext(User $student): string
    {
        $lines = ['Informasi tentang siswa yang sedang bertanya:', '- Nama panggilan: '.$student->name];

        if (filled($student->class_name)) {
            $lines[] = '- Kelas: '.$student->class_name;
        }

        $assessment = $student->latestAssessment;

        if ($assessment !== null) {
            $lines[] = '- Hasil asesmen minat terbaru (kode RIASEC): '.$assessment->top_codes.' = '
                .implode(', ', RiasecAssessment::labelsFor($assessment->top_codes));

            if (filled($assessment->reflection)) {
                $lines[] = '- Refleksi siswa atas hasil asesmen: '.$assessment->reflection;
            }
        } else {
            $lines[] = '- Siswa belum mengikuti asesmen minat. Jika relevan, sarankan mengikuti menu "Asesmen Minat Bakat".';
        }

        $careers = Career::query()->orderBy('name')->get(['name', 'field', 'riasec_codes']);

        if ($careers->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'Jurusan yang informasinya tersedia di menu "Informasi Karier" Nexa (nama, rumpun, kode RIASEC):';

            foreach ($careers as $career) {
                $lines[] = "- {$career->name} ({$career->field}, {$career->riasec_codes})";
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Send the conversation to the configured AI provider (services.ai.provider) and return its text.
     *
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function complete(string $system, array $messages, string $effort, int $maxTokens): string
    {
        $text = match (config('services.ai.provider')) {
            'gemini' => $this->completeWithGemini($system, $messages, $maxTokens),
            default => $this->completeWithClaude($system, $messages, $effort, $maxTokens),
        };

        if (trim($text) === '') {
            throw new AssistantUnavailableException('Nexa tidak memberikan jawaban. Coba ulangi pertanyaanmu.');
        }

        return trim($text);
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function completeWithGemini(string $system, array $messages, int $maxTokens): string
    {
        $apiKey = config('services.gemini.key');

        if (blank($apiKey)) {
            throw new AssistantUnavailableException('Layanan AI belum diaktifkan: isi GEMINI_API_KEY di file .env.');
        }

        // The main model first; when it is overloaded or too slow, the lighter fallback model.
        $models = array_values(array_unique(array_filter([
            config('services.gemini.model'),
            config('services.gemini.fallback_model'),
        ])));

        // PHP stops a request after 30 seconds by default, which would kill the request before
        // the fallback model gets its turn. The main model gets 15 seconds; the fallback up to 75,
        // because a full RPL draft is long and Google is sometimes slow to start answering.
        set_time_limit(120);

        foreach ($models as $index => $model) {
            $isLastModel = $index === count($models) - 1;

            try {
                $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
                    ->timeout($isLastModel ? 75 : 15)
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                        'systemInstruction' => ['parts' => [['text' => $system]]],
                        'contents' => array_map(fn (array $message): array => [
                            'role' => $message['role'] === 'assistant' ? 'model' : 'user',
                            'parts' => [['text' => $message['content']]],
                        ], $messages),
                        'generationConfig' => ['maxOutputTokens' => $maxTokens],
                    ]);
            } catch (ConnectionException $exception) {
                Log::warning('Nexa: Gemini tidak dapat dihubungi.', ['model' => $model, 'message' => $exception->getMessage()]);

                if ($isLastModel) {
                    throw new AssistantUnavailableException('Layanan AI sedang tidak dapat dihubungi. Coba lagi nanti.');
                }

                continue;
            }

            if (! $isLastModel && in_array($response->status(), [429, 500, 503], true)) {
                Log::warning('Nexa: model Gemini sibuk, memakai model cadangan.', ['model' => $model, 'status' => $response->status()]);

                continue;
            }

            break;
        }

        if ($response->status() === 429) {
            throw new AssistantUnavailableException('Layanan AI sedang sibuk atau kuota habis. Coba lagi dalam satu menit.');
        }

        if (in_array($response->status(), [400, 401, 403, 404], true)) {
            Log::error('Nexa: permintaan ke Gemini ditolak.', ['status' => $response->status(), 'body' => $response->json('error.message')]);

            throw new AssistantUnavailableException('Layanan AI belum dikonfigurasi dengan benar (periksa GEMINI_API_KEY dan GEMINI_MODEL).');
        }

        if ($response->failed()) {
            Log::warning('Nexa: permintaan ke Gemini gagal.', ['status' => $response->status(), 'body' => $response->json('error.message')]);

            throw new AssistantUnavailableException('Layanan AI sedang tidak dapat dihubungi. Coba lagi nanti.');
        }

        $candidate = $response->json('candidates.0');

        if ($response->json('promptFeedback.blockReason') || in_array($candidate['finishReason'] ?? null, ['SAFETY', 'PROHIBITED_CONTENT', 'BLOCKLIST', 'SPII'], true)) {
            throw new AssistantUnavailableException('Nexa tidak dapat menjawab pertanyaan ini. Silakan diskusikan langsung dengan guru BK.');
        }

        return collect($candidate['content']['parts'] ?? [])
            ->reject(fn (array $part): bool => (bool) ($part['thought'] ?? false))
            ->pluck('text')
            ->filter()
            ->implode('');
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function completeWithClaude(string $system, array $messages, string $effort, int $maxTokens): string
    {
        try {
            $response = $this->client()->beta->messages->create(
                model: config('services.anthropic.model'),
                maxTokens: $maxTokens,
                system: $system,
                messages: $messages,
                outputConfig: ['effort' => $effort],
                fallbacks: 'default',
                betas: ['server-side-fallback-2026-07-01'],
            );
        } catch (AuthenticationException $exception) {
            Log::error('Nexa: Anthropic API key ditolak.', ['message' => $exception->getMessage()]);

            throw new AssistantUnavailableException('Layanan AI belum dikonfigurasi dengan benar. Hubungi admin sekolah.');
        } catch (RateLimitException) {
            throw new AssistantUnavailableException('Layanan AI sedang sibuk. Coba lagi dalam satu menit.');
        } catch (APIStatusException|APIConnectionException $exception) {
            Log::warning('Nexa: permintaan ke Claude gagal.', ['message' => $exception->getMessage()]);

            throw new AssistantUnavailableException('Layanan AI sedang tidak dapat dihubungi. Coba lagi nanti.');
        }

        if ($response->stopReason === 'refusal') {
            throw new AssistantUnavailableException('Nexa tidak dapat menjawab pertanyaan ini. Silakan diskusikan langsung dengan guru BK.');
        }

        $text = '';

        foreach ($response->content as $block) {
            if ($block->type === 'text') {
                $text .= $block->text;
            }
        }

        return $text;
    }

    private function client(): Client
    {
        if ($this->client !== null) {
            return $this->client;
        }

        $apiKey = config('services.anthropic.key');

        if (blank($apiKey)) {
            throw new AssistantUnavailableException('Layanan AI belum diaktifkan: isi ANTHROPIC_API_KEY di file .env.');
        }

        return $this->client = new Client(apiKey: $apiKey);
    }
}
