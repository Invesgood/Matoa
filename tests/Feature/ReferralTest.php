<?php

namespace Tests\Feature;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_request_a_referral(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->post('/rujukan', [
                'source' => 'asesmen',
                'topic' => 'Membahas hasil asesmen',
                'message' => 'Saya bingung antara dua jurusan.',
            ])
            ->assertRedirect(route('referrals.index'));

        $this->assertDatabaseHas('referrals', [
            'student_id' => $student->id,
            'source' => 'asesmen',
            'status' => 'menunggu',
        ]);
    }

    public function test_counselor_sees_all_referrals_and_can_respond(): void
    {
        $referral = Referral::factory()->create(['topic' => 'Bingung memilih jurusan']);
        $counselor = User::factory()->counselor()->create();

        $this->actingAs($counselor)->get('/rujukan')->assertOk()->assertSee('Bingung memilih jurusan');

        $this->patch("/rujukan/{$referral->id}", [
            'status' => 'dijadwalkan',
            'scheduled_at' => '2026-11-20 10:00',
            'counselor_note' => 'Sampai jumpa di ruang BK.',
        ])->assertRedirect();

        $referral->refresh();
        $this->assertSame('dijadwalkan', $referral->status);
        $this->assertTrue($referral->counselor->is($counselor));
    }

    public function test_students_only_see_their_own_referrals_and_cannot_update_them(): void
    {
        $others = Referral::factory()->create(['topic' => 'Rahasia siswa lain']);
        $student = User::factory()->create();

        $this->actingAs($student)->get('/rujukan')->assertOk()->assertDontSee('Rahasia siswa lain');
        $this->patch("/rujukan/{$others->id}", ['status' => 'selesai'])->assertForbidden();
    }

    public function test_referral_form_is_prefilled_from_the_link(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/rujukan/ajukan?sumber=konsultasi&topik=Tindak+lanjut')
            ->assertOk()
            ->assertSee('value="konsultasi"', false)
            ->assertSee('value="Tindak lanjut"', false);
    }
}
