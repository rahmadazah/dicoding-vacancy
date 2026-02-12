<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vacancy;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $vacancies = Vacancy::when($search, function ($query, $search) {
            $query->where('title', 'like', '%' . $search . '%');
        })->get();

        return response()->json([
            'data' => $vacancies
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'position' => 'required|string',
            'employment_type' => 'required|string',
            'candidate_needed' => 'required|integer',
            'expired_at' => 'required|date',
            'location' => 'required|string',
            'is_remote' => 'required|boolean',
            'description' => 'required|string',
            'salary_min' => 'nullable|integer',
            'salary_max' => 'nullable|integer',
            'show_salary' => 'required|boolean',
            'min_experience' => 'required|string',
        ]);

        $vacancy = Vacancy::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Vacancy created successfully',
            'data' => $vacancy
        ], 201);
    }

    public function show($id)
    {
        $vacancy = Vacancy::find($id);

        if (!$vacancy) {
            return response()->json([
                'success' => false,
                'message' => 'Vacancy not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $vacancy
        ]);
    }

    public function update(Request $request, $id)
    {
        $vacancy = Vacancy::find($id);

        if (!$vacancy) {
            return response()->json([
                'success' => false,
                'message' => 'Vacancy not found'
            ], 404);
        }

        $vacancy->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vacancy updated',
            'data' => $vacancy
        ]);
    }

    public function delete($id)
    {
        $vacancy = Vacancy::find($id);

        if (!$vacancy) {
            return response()->json([
                'success' => false,
                'message' => 'Vacancy not found'
            ], 404);
        }

        $vacancy->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vacancy deleted'
        ]);
    }
}
