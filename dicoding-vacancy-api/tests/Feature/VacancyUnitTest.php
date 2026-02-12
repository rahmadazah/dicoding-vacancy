<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Validator;

class VacancyUnitTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_vacancy_validation_fails_if_salary_negative()
    {
        $data = [
            'title' => 'Backend Dev',
            'company' => 'ABC',
            'salary' => -5000
        ];

        $validator = Validator::make($data, [
            'title' => 'required',
            'company' => 'required',
            'salary' => 'required|integer|min:0'
        ]);

        $this->assertTrue($validator->fails());
    }
}
