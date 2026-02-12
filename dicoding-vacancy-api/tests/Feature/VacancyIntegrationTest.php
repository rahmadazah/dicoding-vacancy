<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Vacancy;

class VacancyIntegrationTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    public function test_can_get_vacancy_list()
    {
        Vacancy::factory()->create([
            'title' => 'Frontend Developer'
        ]);

        $response = $this->getJson('/api/vacancies');

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'title' => 'Frontend Developer'
                 ]);
    }

    public function test_can_search_vacancy()
    {
        Vacancy::factory()->create([
            'title' => 'Backend Developer'
        ]);

        $response = $this->getJson('/api/vacancies?search=Backend');

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'title' => 'Backend Developer'
                 ]);
    }
}
