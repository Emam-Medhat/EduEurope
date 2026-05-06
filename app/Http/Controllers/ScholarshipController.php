<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\Country;
use App\Models\Degree;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholarship::with(['country', 'degree', 'university']);

        // Search by title or provider
        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('provider_name', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%");
            });
        }

        // Country filter
        if ($request->filled('country')) {
            $query->whereHas('country', function($q) use ($request) {
                $q->where('name_en', $request->input('country'));
            });
        }

        // Degree level filter
        if ($request->filled('degree')) {
            $query->whereHas('degree', function($q) use ($request) {
                $q->where('name', $request->input('degree'));
            });
        }

        // Funding type filter
        if ($request->filled('funding')) {
            $query->where('funding_type', $request->input('funding'));
        }

        
        // University filter
        if ($request->filled('university')) {
            $query->whereHas('university', function($q) use ($request) {
                $q->where('name_en', $request->input('university'));
            });
        }

        // Deadline filters
        if ($request->filled('deadline')) {
            $deadline = $request->input('deadline');
            $now = now();
            
            switch ($deadline) {
                case 'upcoming':
                    $query->where('deadline_date', '>', $now);
                    break;
                case 'this_month':
                    $query->where('deadline_date', '>', $now)
                          ->where('deadline_date', '<=', $now->copy()->endOfMonth());
                    break;
                case 'next_3_months':
                    $query->where('deadline_date', '>', $now)
                          ->where('deadline_date', '<=', $now->copy()->addMonths(3));
                    break;
                case 'urgent':
                    $query->where('deadline_date', '>', $now)
                          ->where('deadline_date', '<=', $now->copy()->addDays(30));
                    break;
            }
        }

        // Sorting
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'deadline':
                $query->orderBy('deadline_date', 'asc');
                break;
            case 'deadline_desc':
                $query->orderBy('deadline_date', 'desc');
                break;
            case 'funding_amount':
                $query->orderBy('funding_amount', 'desc');
                break;
            case 'popularity':
                $query->orderBy('views_count', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $scholarships = $query->paginate(12)->withQueryString();
        
        // Get filter options
        $countries = Country::whereHas('scholarships')->orderBy('name_en')->pluck('name_en');
        $degrees = Degree::whereHas('scholarships')->orderBy('name')->pluck('name');
        $universities = \App\Models\University::whereHas('scholarships')->orderBy('name_en')->pluck('name_en');

        return view('scholarships.index', compact('scholarships', 'countries', 'degrees', 'universities'));
    }

    public function show($slug)
    {
        $scholarship = Scholarship::with(['country', 'degree', 'university'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('scholarships.show', compact('scholarship'));
    }
}
