<?php

namespace Tests\Feature;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_summarises_the_counselors_referrals_in_the_period(): void
    {
        $counselor = User::factory()->counselor()->create();
        $student = User::factory()->create(['name' => 'Andi Pratama']);

        Referral::factory()->for($student, 'student')->create([
            'counselor_id' => $counselor->id, 'topic' => 'Bingung jurusan', 'source' => 'asesmen',
            'status' => 'selesai', 'created_at' => '2026-10-05 09:00',
        ]);
        Referral::factory()->for($student, 'student')->create([
            'counselor_id' => $counselor->id, 'topic' => 'Lanjutan diskusi', 'source' => 'konsultasi',
            'status' => 'menunggu', 'created_at' => '2026-10-20 09:00',
        ]);
        Referral::factory()->create(['counselor_id' => $counselor->id, 'topic' => 'Di luar periode', 'created_at' => '2026-09-30 23:00']);
        Referral::factory()->create(['topic' => 'Milik guru lain', 'created_at' => '2026-10-10 09:00']);

        $response = $this->actingAs($counselor)->get('/laporan?dari=2026-10-01&sampai=2026-10-31');

        $response->assertOk()
            ->assertSee('Bingung jurusan')
            ->assertSee('Lanjutan diskusi')
            ->assertDontSee('Di luar periode')
            ->assertDontSee('Milik guru lain');

        $this->assertSame(2, $response->viewData('referrals')->count());
        $this->assertSame(1, $response->viewData('studentCount'));
        $this->assertSame(1, $response->viewData('statusCounts')['selesai']);
        $this->assertSame(1, $response->viewData('sourceCounts')['konsultasi']);
    }

    public function test_report_defaults_to_the_current_month(): void
    {
        $counselor = User::factory()->counselor()->create();
        Referral::factory()->create(['counselor_id' => $counselor->id, 'topic' => 'Bulan ini']);

        $response = $this->actingAs($counselor)->get('/laporan');

        $response->assertOk()->assertSee('Bulan ini');
        $this->assertTrue($response->viewData('from')->isSameDay(now()->startOfMonth()));
    }

    public function test_report_can_be_downloaded_as_csv(): void
    {
        $counselor = User::factory()->counselor()->create();
        $student = User::factory()->create(['name' => 'Andi Pratama', 'class_name' => 'XII IPA 1']);
        Referral::factory()->for($student, 'student')->create([
            'counselor_id' => $counselor->id, 'topic' => 'Bingung jurusan', 'created_at' => '2026-10-05 09:00',
        ]);

        $response = $this->actingAs($counselor)->get('/laporan/unduh?dari=2026-10-01&sampai=2026-10-31');

        $response->assertOk()->assertDownload('rekap-rujukan-2026-10-01-sd-2026-10-31.csv');
        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('"Nama siswa";Kelas;Topik', $csv);
        $this->assertStringContainsString('"Andi Pratama";"XII IPA 1";"Bingung jurusan"', $csv);
    }

    public function test_end_date_cannot_be_before_start_date(): void
    {
        $this->actingAs(User::factory()->counselor()->create())
            ->get('/laporan?dari=2026-10-31&sampai=2026-10-01')
            ->assertSessionHasErrors('sampai');
    }

    public function test_students_cannot_open_reports(): void
    {
        $this->actingAs(User::factory()->create())->get('/laporan')->assertForbidden();
        $this->get('/laporan/unduh')->assertForbidden();
    }
}
