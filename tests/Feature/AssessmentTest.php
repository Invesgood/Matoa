<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Career;
use App\Models\User;
use App\Support\RiasecAssessment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_complete_the_assessment(): void
    {
        $student = User::factory()->create();
        $answers = [];

        foreach (RiasecAssessment::QUESTIONS as $number => $question) {
            $answers[$number] = in_array($question['type'], ['S', 'A', 'I'], true) ? 2 : 0;
        }

        $this->actingAs($student)
            ->post('/asesmen', ['answers' => $answers])
            ->assertRedirect();

        $assessment = $student->assessments()->sole();

        $this->assertSame('IAS', $assessment->top_codes);
        $this->assertSame(10, $assessment->scores['S']);
        $this->assertSame(0, $assessment->scores['R']);
    }

    public function test_every_statement_must_be_answered(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/asesmen', ['answers' => [1 => 2]])
            ->assertSessionHasErrors(['answers.2', 'answers.30']);

        $this->assertDatabaseCount('assessments', 0);
    }

    public function test_student_can_save_a_reflection_on_their_result(): void
    {
        $assessment = Assessment::factory()->create();

        $this->actingAs($assessment->user)
            ->patch("/asesmen/{$assessment->id}/refleksi", ['reflection' => 'Saya memang suka menolong teman.'])
            ->assertRedirect();

        $this->assertSame('Saya memang suka menolong teman.', $assessment->fresh()->reflection);
    }

    public function test_students_cannot_see_another_students_result(): void
    {
        $assessment = Assessment::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get("/asesmen/{$assessment->id}")
            ->assertNotFound();
    }

    public function test_counselors_cannot_take_the_student_assessment(): void
    {
        $this->actingAs(User::factory()->counselor()->create())
            ->get('/asesmen/mulai')
            ->assertForbidden();
    }

    public function test_assessment_form_offers_voice_answering(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/asesmen/mulai')
            ->assertOk()
            ->assertSee('Mulai isi dengan suara')
            ->assertSee('data-question="30"', false);
    }

    public function test_result_page_shows_interests_and_next_steps(): void
    {
        $assessment = Assessment::factory()->create(['top_codes' => 'SAI']);

        $this->actingAs($assessment->user)
            ->get("/asesmen/{$assessment->id}")
            ->assertOk()
            ->assertSee('Tiga minat terkuatmu: SAI')
            ->assertSee('Bahas bersama guru BK');
    }

    public function test_suggested_careers_are_ordered_by_how_well_they_match_the_scores(): void
    {
        Career::factory()->create(['name' => 'Akuntansi', 'riasec_codes' => 'CEI']);
        Career::factory()->create(['name' => 'Desain Komunikasi Visual', 'riasec_codes' => 'AER']);
        Career::factory()->create(['name' => 'Psikologi', 'riasec_codes' => 'SIA']);
        Career::factory()->create(['name' => 'Teknik Sipil', 'riasec_codes' => 'RIC']);

        $assessment = Assessment::factory()->create([
            'scores' => ['R' => 0, 'I' => 6, 'A' => 8, 'S' => 10, 'E' => 2, 'C' => 1],
            'top_codes' => 'SAI',
        ]);

        $this->actingAs($assessment->user)
            ->get("/asesmen/{$assessment->id}")
            ->assertOk()
            ->assertSeeInOrder(['Psikologi', 'Desain Komunikasi Visual'])
            ->assertDontSee('Akuntansi')
            ->assertDontSee('Teknik Sipil');
    }
}
