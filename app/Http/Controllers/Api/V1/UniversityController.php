<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function index(Request $request)
    {
        $query = University::published()->with(['country:id,name_en,slug,flag_url']);

        if ($request->has('country')) {
            $query->whereHas('country', fn($q) => $q->where('slug', $request->country));
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $perPage = $request->get('per_page', 20);
        
        if ($perPage == -1) {
            $universities = $query->orderBy('qs_ranking', 'asc')->get();
            return response()->json([
                'status' => 'success',
                'data' => [
                    'data' => $universities,
                    'total' => $universities->count(),
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $universities->count(),
                ]
            ]);
        }

        $universities = $query->orderBy('qs_ranking', 'asc')->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $universities
        ]);
    }

    public function show($slug)
    {
        $university = University::published()
            ->where('slug', $slug)
            ->with(['country', 'programs.category', 'scholarships'])
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $university
        ]);
    }
}
