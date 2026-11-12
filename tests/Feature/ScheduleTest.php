<?php

namespace Tests\Feature;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_counselor_sees_upcoming_meetings_grouped_by_day_in_time_order(): void
    {
        $this->travelTo('2026-11-16 08:00');
        $counselor = User::factory()->counselor()->create();

        $schedule = fn (string $topic, string $at) => Referral::factory()->create([
            'counselor_id' => $counselor->id, 'status' => 'dijadwalkan', 'topic' => $topic, 'scheduled_at' => $at,
        ]);
        $schedule('Besok siang', '2026-11-17 13:00');
        $schedule('Hari ini pagi', '2026-11-16 09:00');
        $schedule('Hari ini siang', '2026-11-16 12:30');

        $this->actingAs($counselor)
            ->get('/jadwal')
            ->assertOk()
            ->assertSeeInOrder(['Hari ini', 'Hari ini pagi', 'Hari ini siang', 'Besok', 'Besok siang']);
    }

    public function test_past_meetings_not_yet_finished_are_flagged(): void
    {
        $this->travelTo('2026-11-16 08:00');
        $counselor = User::factory()->counselor()->create();
        Referral::factory()->create([
            'counselor_id' => $counselor->id, 'status' => 'dijadwalkan', 'topic' => 'Minggu lalu', 'scheduled_at' => '2026-11-10 10:00',
        ]);

        $this->actingAs($counselor)
            ->get('/jadwal')
            ->assertSee('1 pertemuan sudah lewat tapi belum ditandai selesai')
            ->assertSee('Minggu lalu');
    }

    public function test_schedule_only_lists_the_counselors_own_scheduled_meetings(): void
    {
        $counselor = User::factory()->counselor()->create();
        Referral::factory()->create(['counselor_id' => $counselor->id, 'status' => 'dijadwalkan', 'topic' => 'Punya saya', 'scheduled_at' => now()->addDay()]);
        Referral::factory()->create(['counselor_id' => $counselor->id, 'status' => 'selesai', 'topic' => 'Sudah selesai', 'scheduled_at' => now()->addDay()]);
        Referral::factory()->create(['status' => 'dijadwalkan', 'topic' => 'Guru lain', 'scheduled_at' => now()->addDay()]);

        $this->actingAs($counselor)
            ->get('/jadwal')
            ->assertSee('Punya saya')
            ->assertDontSee('Sudah selesai')
            ->assertDontSee('Guru lain');
    }

    public function test_empty_schedule_points_to_waiting_referrals(): void
    {
        $this->actingAs(User::factory()->counselor()->create())
            ->get('/jadwal')
            ->assertSee('Belum ada jadwal mendatang');
    }

    public function test_students_see_only_their_own_meetings_without_counselor_actions(): void
    {
        $this->travelTo('2026-11-16 08:00');
        $student = User::factory()->create();
        $counselor = User::factory()->counselor()->create(['name' => 'Ibu Rina']);

        Referral::factory()->for($student, 'student')->create([
            'counselor_id' => $counselor->id, 'status' => 'dijadwalkan', 'topic' => 'Diskusi jurusan', 'scheduled_at' => '2026-11-17 10:00',
        ]);
        Referral::factory()->create(['status' => 'dijadwalkan', 'topic' => 'Siswa lain', 'scheduled_at' => '2026-11-17 11:00']);

        $this->actingAs($student)
            ->get('/jadwal')
            ->assertOk()
            ->assertSee('Pertemuanmu dengan guru BK')
            ->assertSee('Besok')
            ->assertSee('Bertemu Ibu Rina')
            ->assertSeeInOrder(['Pukul', '10.00'])
            ->assertSee('Diskusi jurusan')
            ->assertDontSee('Siswa lain')
            ->assertDontSee('Tandai selesai');

        $this->get('/dasbor')->assertSee('Jadwal bimbingan')->assertSee('Besok,')->assertSee('pukul 10.00')->assertSee('Bertemu Ibu Rina');
    }

    public function test_student_without_meetings_is_invited_to_request_one(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/jadwal')
            ->assertSee('Belum ada jadwal mendatang')
            ->assertSee('Ajukan rujukan');
    }
}
