<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_career_list_shows_source_and_update_date(): void
    {
        $career = Career::factory()->create([
            'name' => 'Psikologi',
            'source_name' => 'PDDikti',
            'source_updated_at' => '2026-10-01',
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/karier')
            ->assertOk()
            ->assertSee('Psikologi')
            ->assertSee('Sumber:')
            ->assertSee('PDDikti')
            ->assertSee('datetime="2026-10-01"', false);

        $this->get("/karier/{$career->slug}")->assertOk()->assertSee('Diperbarui');
    }

    public function test_career_list_can_be_searched(): void
    {
        Career::factory()->create(['name' => 'Kedokteran']);
        Career::factory()->create(['name' => 'Akuntansi']);

        $this->actingAs(User::factory()->create())
            ->get('/karier?q=Kedok')
            ->assertSee('Kedokteran')
            ->assertDontSee('Akuntansi');
    }

    public function test_comparison_keeps_the_chosen_order_without_ranking(): void
    {
        $first = Career::factory()->create(['name' => 'Zoologi Terapan']);
        $second = Career::factory()->create(['name' => 'Arsitektur Lanskap']);

        $this->actingAs(User::factory()->create())
            ->get('/bandingkan?karier[]='.$first->id.'&karier[]='.$second->id)
            ->assertOk()
            ->assertSeeInOrder(['Zoologi Terapan', 'Arsitektur Lanskap'])
            ->assertSee('bukan peringkat')
            ->assertDontSee('Skor kecocokan');
    }

    public function test_comparison_is_limited_to_three_programmes(): void
    {
        $ids = Career::factory()->count(4)->create()->pluck('id')->all();

        $this->actingAs(User::factory()->create())
            ->get('/bandingkan?'.http_build_query(['karier' => $ids]))
            ->assertSessionHasErrors('karier');
    }
}
