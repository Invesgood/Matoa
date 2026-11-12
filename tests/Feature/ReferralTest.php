<?php

namespace Tests\Feature;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_chooses_a_counselor_when_requesting_a_referral(): void
    {
        $student = User::factory()->create();
        $counselor = User::factory()->counselor()->create(['name' => 'Ibu Rina']);

        $this->actingAs($student)
            ->get('/rujukan/ajukan')
            ->assertOk()
            ->assertSee('Pilih guru BK yang ingin kamu temui')
            ->assertSee('Ibu Rina');

        $this->post('/rujukan', [
            'counselor_id' => $counselor->id,
            'source' => 'asesmen',
            'topic' => 'Membahas hasil asesmen',
            'message' => 'Saya bingung antara dua jurusan.',
        ])->assertRedirect(route('referrals.index'));

        $this->assertDatabaseHas('referrals', [
            'student_id' => $student->id,
            'counselor_id' => $counselor->id,
            'source' => 'asesmen',
            'status' => 'menunggu',
        ]);

        $this->get('/rujukan')->assertSee('Guru BK: Ibu Rina');
    }

    public function test_student_must_choose_an_existing_counselor(): void
    {
        $student = User::factory()->create();
        $anotherStudent = User::factory()->create();
        $request = ['source' => 'manual', 'topic' => 'Topik', 'message' => 'Pesan'];

        $this->actingAs($student)->post('/rujukan', $request)->assertSessionHasErrors('counselor_id');
        $this->post('/rujukan', [...$request, 'counselor_id' => $anotherStudent->id])->assertSessionHasErrors('counselor_id');

        $this->assertDatabaseCount('referrals', 0);
    }

    public function test_counselor_only_sees_referrals_addressed_to_them(): void
    {
        $counselor = User::factory()->counselor()->create();
        Referral::factory()->create(['topic' => 'Untuk saya', 'counselor_id' => $counselor->id]);
        Referral::factory()->create(['topic' => 'Untuk guru lain']);

        $this->actingAs($counselor)
            ->get('/rujukan')
            ->assertOk()
            ->assertSee('Untuk saya')
            ->assertDontSee('Untuk guru lain');
    }

    public function test_counselor_can_respond_to_their_referral(): void
    {
        $counselor = User::factory()->counselor()->create();
        $referral = Referral::factory()->create(['counselor_id' => $counselor->id]);

        $this->actingAs($counselor)->patch("/rujukan/{$referral->id}", [
            'status' => 'dijadwalkan',
            'scheduled_at' => '2026-11-20 10:00',
            'counselor_note' => 'Sampai jumpa di ruang BK.',
        ])->assertSessionHasNoErrors();

        $referral->refresh();
        $this->assertSame('dijadwalkan', $referral->status);
        $this->assertTrue($referral->counselor->is($counselor));
    }

    public function test_counselor_cannot_respond_to_another_counselors_referral(): void
    {
        $referral = Referral::factory()->create();

        $this->actingAs(User::factory()->counselor()->create())
            ->patch("/rujukan/{$referral->id}", ['status' => 'selesai'])
            ->assertForbidden();

        $this->assertSame('menunggu', $referral->fresh()->status);
    }

    public function test_older_referrals_without_a_counselor_can_be_answered_by_any_counselor(): void
    {
        $referral = Referral::factory()->create(['topic' => 'Rujukan lama', 'counselor_id' => null]);
        $counselor = User::factory()->counselor()->create();

        $this->actingAs($counselor)->get('/rujukan')->assertSee('Rujukan lama');
        $this->patch("/rujukan/{$referral->id}", ['status' => 'selesai'])->assertSessionHasNoErrors();

        $this->assertTrue($referral->fresh()->counselor->is($counselor));
    }

    public function test_counselor_can_only_schedule_or_finish_a_referral(): void
    {
        $counselor = User::factory()->counselor()->create();
        $referral = Referral::factory()->create(['counselor_id' => $counselor->id]);

        $this->actingAs($counselor)
            ->get('/rujukan')
            ->assertSee('<option value="dijadwalkan"', false)
            ->assertSee('<option value="selesai"', false)
            ->assertDontSee('<option value="menunggu"', false);

        $this->patch("/rujukan/{$referral->id}", ['status' => 'menunggu'])->assertSessionHasErrors('status');
        $this->patch("/rujukan/{$referral->id}", ['status' => 'dijadwalkan'])->assertSessionHasErrors('scheduled_at');

        $this->patch("/rujukan/{$referral->id}", ['status' => 'selesai'])->assertSessionHasNoErrors();
        $this->assertSame('selesai', $referral->fresh()->status);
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

    public function test_response_area_depends_on_the_referral_status(): void
    {
        $counselor = User::factory()->counselor()->create();
        $scheduled = Referral::factory()->create([
            'counselor_id' => $counselor->id, 'status' => 'dijadwalkan', 'scheduled_at' => '2026-11-20 10:00',
        ]);

        $this->actingAs($counselor)->get('/rujukan')
            ->assertSee('Tandai selesai')->assertSee('Ubah jadwal')->assertDontSee('Kirim tanggapan');

        Referral::factory()->create(['counselor_id' => $counselor->id]);
        Referral::factory()->create(['counselor_id' => $counselor->id, 'status' => 'selesai']);

        $this->get('/rujukan?status=menunggu')
            ->assertSee('Kirim tanggapan')->assertDontSee('Tandai selesai');

        $this->get('/rujukan?status=selesai')
            ->assertSee('Ubah catatan')->assertDontSee('Kirim tanggapan')->assertDontSee('Tandai selesai');
    }

    public function test_marking_as_finished_keeps_the_schedule_and_note(): void
    {
        $counselor = User::factory()->counselor()->create();
        $referral = Referral::factory()->create([
            'counselor_id' => $counselor->id, 'status' => 'dijadwalkan',
            'scheduled_at' => '2026-11-20 10:00', 'counselor_note' => 'Bawa hasil asesmen.',
        ]);

        $this->actingAs($counselor)->patch("/rujukan/{$referral->id}", ['status' => 'selesai'])->assertSessionHasNoErrors();

        $referral->refresh();
        $this->assertSame('selesai', $referral->status);
        $this->assertSame('2026-11-20 10:00', $referral->scheduled_at->format('Y-m-d H:i'));
        $this->assertSame('Bawa hasil asesmen.', $referral->counselor_note);
    }

    public function test_students_and_counselors_share_the_same_status_filters(): void
    {
        $student = User::factory()->create();
        Referral::factory()->for($student, 'student')->create(['topic' => 'Masih menunggu']);
        Referral::factory()->for($student, 'student')->create(['topic' => 'Sudah beres', 'status' => 'selesai']);

        $this->actingAs($student)->get('/rujukan')
            ->assertSee('Menunggu tanggapan')->assertSee('Masih menunggu')->assertSee('Sudah beres');

        $this->get('/rujukan?status=selesai')->assertSee('Sudah beres')->assertDontSee('Masih menunggu');
        $this->get('/rujukan?status=menunggu')->assertSee('Masih menunggu')->assertDontSee('Sudah beres');
        $this->get('/rujukan')->assertDontSee('status=dijadwalkan', false);
        $this->get('/rujukan?status=dijadwalkan')->assertSessionHasErrors('status');

        $counselor = User::factory()->counselor()->create();
        $this->actingAs($counselor)->get('/rujukan')->assertDontSee('status=dijadwalkan', false);
    }
}
