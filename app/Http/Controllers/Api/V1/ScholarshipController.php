<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholarship::published()->with(['university', 'country', 'degree']);

        if ($request->has('country')) {
            $query->whereHas('country', fn($q) => $q->where('slug', $request->country));
        }

        if ($request->has('funding_type')) {
            $query->where('funding_type', $request->funding_type);
        }

        $scholarships = $query->orderBy('application_deadline', 'asc')->paginate(12);

        return response()->json([
            'status' => 'success',
            'data' => $scholarships
        ]);
    }

    public function show($slug)
    {
        $scholarship = Scholarship::published()
            ->where('slug', $slug)
            ->with(['university', 'country', 'degree', 'program'])
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $scholarship
        ]);
    }
}
