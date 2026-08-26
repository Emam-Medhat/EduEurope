<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\Country;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function index(Request $request)
    {
        $query = University::with(['country'])
            ->withCount('scholarships')
            ->where(function ($q) {
                $q->where('status', 'published')->orWhereNull('status');
            })
            ->where(function ($q) {
                $q->where('is_active', true)->orWhereNull('is_active');
            });

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($w) use ($q) {
                $w->where('name_en', 'like', "%{$q}%")
                  ->orWhere('name_ar', 'like', "%{$q}%")
                  ->orWhere('city', 'like', "%{$q}%");
            });
        }

        if ($request->filled('country')) {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('slug', $request->input('country'));
            });
        }

        if ($request->filled('type')) {
            $types = (array) $request->input('type');
            $query->whereIn('type', $types);
        }

        if ($request->filled('tuition_min') && is_numeric($request->input('tuition_min'))) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('tuition_min')
                  ->orWhere('tuition_min', '>=', (int) $request->input('tuition_min'));
            });
        }
        if ($request->filled('tuition_max') && is_numeric($request->input('tuition_max'))) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('tuition_min')
                  ->orWhere('tuition_min', '<=', (int) $request->input('tuition_max'));
            });
        }

        if ($request->filled('qs_min') && is_numeric($request->input('qs_min'))) {
            $query->where('qs_ranking', '>=', (int) $request->input('qs_min'));
        }
        if ($request->filled('qs_max') && is_numeric($request->input('qs_max'))) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('qs_ranking')
                  ->orWhere('qs_ranking', '<=', (int) $request->input('qs_max'));
            });
        }

        if ($request->boolean('has_scholarships') || $request->input('scholarships') === 'yes') {
            $query->whereHas('scholarships');
        }

        $sort = $request->input('sort', 'qs');
        switch ($sort) {
            case 'latest':
            case 'newest':
                $query->orderByDesc('created_at');
                break;
            case 'most_scholarships':
            case 'scholarships':
                $query->orderByDesc('scholarships_count');
                break;
            case 'qs':
            case 'ranking':
            default:
                $query->orderByRaw('COALESCE(qs_ranking, 999999) ASC');
                break;
        }

        $universities = $query->paginate(24)->withQueryString();
        $countries = Country::orderBy('name_en')->get(['id', 'name_en', 'name_ar', 'slug', 'flag_url']);

        return view('universities.index', compact('universities', 'countries'));
    }

    public function show($slug)
    {
        $university = University::with([
                'country',
                'programs.category',
                'scholarships',
                'rankings',
                'reviews.user',
                'coverImage',
                'logoImage',
            ])
            ->withCount(['scholarships', 'programs', 'reviews'])
            ->where('slug', $slug)
            ->firstOrFail();

        if (method_exists($university, 'incrementViews')) {
            $university->incrementViews();
        }

        $programsByDegree = $university->programs->groupBy(function ($program) {
            return $program->level ?: 'other';
        });

        $gallery = collect();
        try {
            if ($university->coverImage?->url) {
                $gallery->push($university->coverImage->url);
            }
            if ($university->cover_image) {
                $cover = str_starts_with($university->cover_image, 'http')
                    ? $university->cover_image
                    : asset($university->cover_image);
                $gallery->push($cover);
            }
            if ($university->logoImage?->url) {
                $gallery->push($university->logoImage->url);
            }
            if ($university->logo_url) {
                $gallery->push($university->logo_url);
            }
        } catch (\Throwable $e) {
            $gallery = collect();
        }
        $gallery = $gallery->filter()->unique()->values();

        $rankingsRows = collect();
        if ($university->qs_ranking) {
            $rankingsRows->push([
                'source' => 'QS',
                'rank' => $university->qs_ranking,
                'year' => now()->year,
                'subject' => 'Overall',
            ]);
        }
        if ($university->the_ranking) {
            $rankingsRows->push([
                'source' => 'THE',
                'rank' => $university->the_ranking,
                'year' => now()->year,
                'subject' => 'Overall',
            ]);
        }
        foreach ($university->rankings as $r) {
            $rankingsRows->push([
                'source' => $r->source,
                'rank' => $r->rank,
                'year' => $r->year,
                'subject' => $r->subject ?: 'Overall',
            ]);
        }

        return view('universities.show', compact(
            'university',
            'programsByDegree',
            'gallery',
            'rankingsRows'
        ));
    }
}
