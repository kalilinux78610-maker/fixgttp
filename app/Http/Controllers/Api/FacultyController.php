<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faculty;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::with('school', 'user')->get();

        return response()->json([
            'success' => true,
            'data' => $faculties,
        ]);
    }

    public function show($id)
    {
        $faculty = Faculty::with('school', 'user')->find($id);

        if (! $faculty) {
            return response()->json([
                'success' => false,
                'message' => 'Faculty not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $faculty,
        ]);
    }
}