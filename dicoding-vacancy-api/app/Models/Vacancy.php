<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasFactory;

    protected $table = 'vacancies';

    protected $fillable = [
        'title',
        'position',
        'employment_type',
        'candidate_needed',
        'expired_at',
        'location',
        'is_remote',
        'description',
        'salary_min',
        'salary_max',
        'show_salary',
        'min_experience'
    ];
}
