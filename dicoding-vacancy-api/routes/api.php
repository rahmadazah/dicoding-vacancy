<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VacancyController;

Route::get('/vacancies', [VacancyController::class, 'index']);
Route::post('/vacancies', [VacancyController::class, 'store']);
Route::get('/vacancies/{id}', [VacancyController::class, 'show']);
Route::put('/vacancies/{id}', [VacancyController::class, 'update']);
Route::delete('/vacancies/{id}', [VacancyController::class, 'delete']);
