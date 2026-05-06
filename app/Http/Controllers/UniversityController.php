<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\Country;
use App\Models\ProgramCategory;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function index(Request $request)
    {
        $query = University::with(['country', 'programs.category']);

        // Keyword search
        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function($w) use ($q) {
                $w->where('name_en', 'like', "%{$q}%")
                  ->orWhere('name_ar', 'like', "%{$q}%")
                  ->orWhere('city', 'like', "%{$q}%");
            });
        }

        // Country filter
        if ($request->filled('country')) {
            $query->whereHas('country', function($q) use ($request) {
                $q->where('slug', $request->input('country'));
            });
        }

        // Institution type filter
        if ($request->filled('type')) {
            $types = (array) $request->input('type');
            $query->whereIn('type', $types);
        }

        // Tuition range filter
        if ($request->filled('tuition_min') && is_numeric($request->input('tuition_min'))) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('tuition_min')
                  ->orWhere('tuition_min', '>=', $request->input('tuition_min'));
            });
        }
        if ($request->filled('tuition_max') && is_numeric($request->input('tuition_max'))) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('tuition_min')
                  ->orWhere('tuition_min', '<=', $request->input('tuition_max'));
            });
        }

        // Field / Program category filter
        if ($request->filled('field')) {
            $query->whereHas('programs.category', function ($q) use ($request) {
                $q->where('slug', $request->input('field'));
            });
        }

        // Scholarships filter
        if ($request->filled('scholarships')) {
            $scholarshipType = $request->input('scholarships');
            if ($scholarshipType === 'yes') {
                $query->whereHas('scholarships');
            } elseif ($scholarshipType === 'fully_funded') {
                $query->whereHas('scholarships', function ($q) {
                    $q->where('funding_type', 'full');
                });
            }
        }

        // Sorting
        $sort = $request->input('sort', 'ranking');
        switch ($sort) {
            case 'cheapest':
                $query->orderByRaw('COALESCE(tuition_min, 999999999) ASC');
                break;
            case 'popular':
                $query->orderBy('views_count', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'ranking':
            default:
                $query->orderByRaw('COALESCE(qs_ranking, 999999) ASC');
                break;
        }

        $universities = $query->paginate(24)->withQueryString();
        $countries = Country::orderBy('name_en')->get();
        $fields = ProgramCategory::orderBy('name_en')->get();

        return view('universities.index', compact('universities', 'countries', 'fields'));
    }

    public function show($slug)
    {
        $university = University::with(['country', 'programs', 'scholarships'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('universities.show', compact('university'));
    }
}
