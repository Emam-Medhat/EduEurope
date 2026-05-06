<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        // We'll pass the attributes to the view
        $comparisonAttributes = [
            ['name' => 'Official Ranking', 'key' => 'qs_ranking', 'icon' => 'trophy', 'description' => 'QS World University Rankings 2024'],
            ['name' => 'Institution Type', 'key' => 'type', 'icon' => 'graduation-cap', 'description' => 'Public or Private Institution'],
            ['name' => 'Tuition (Annual)', 'key' => 'tuition_min', 'icon' => 'dollar-sign', 'description' => 'Minimum annual tuition for international students'],
            ['name' => 'Student Body', 'key' => 'student_count', 'icon' => 'users', 'description' => 'Total number of enrolled students'],
            ['name' => 'Acceptance Rate', 'key' => 'acceptance_rate', 'icon' => 'check-circle-2', 'description' => 'Average undergraduate acceptance rate'],
            ['name' => 'Location', 'key' => 'location', 'icon' => 'map-pin', 'description' => 'Campus city and host country'],
        ];

        // If 'add' parameter is present, we might want to handle it, but Alpine will handle it via LocalStorage
        return view('compare', compact('comparisonAttributes'));
    }

    /**
     * API endpoint to get university details for comparison
     */
    public function data(Request $request)
    {
        $ids = explode(',', $request->input('ids', ''));
        $universities = University::with('country')
            ->whereIn('id', $ids)
            ->get();

        return response()->json($universities);
    }
}
