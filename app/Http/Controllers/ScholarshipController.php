<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Degree;
use App\Models\ProgramCategory;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholarship::with(['country', 'degree', 'university', 'program.category'])
            ->published();

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                    ->orWhere('title_ar', 'like', "%{$q}%")
                    ->orWhere('provider_name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('description_ar', 'like', "%{$q}%");
            });
        }

        // Country: multi-select (country[] / country) by id or name
        $countriesFilter = $request->input('country', []);
        if (!is_array($countriesFilter)) {
            $countriesFilter = $countriesFilter !== null && $countriesFilter !== ''
                ? [$countriesFilter]
                : [];
        }
        $countriesFilter = array_values(array_filter($countriesFilter, fn ($v) => $v !== null && $v !== ''));

        if (count($countriesFilter) > 0) {
            $query->where(function ($w) use ($countriesFilter) {
                $ids = array_filter($countriesFilter, 'is_numeric');
                $names = array_diff($countriesFilter, $ids);

                if (count($ids) > 0) {
                    $w->orWhereIn('country_id', $ids);
                }
                if (count($names) > 0) {
                    $w->orWhereHas('country', function ($cq) use ($names) {
                        $cq->whereIn('name_en', $names)
                            ->orWhereIn('slug', $names)
                            ->orWhereIn('name_ar', $names);
                    });
                }
            });
        }

        if ($request->filled('degree')) {
            $degree = $request->input('degree');
            $query->where(function ($w) use ($degree) {
                if (is_numeric($degree)) {
                    $w->where('degree_id', $degree);
                } else {
                    $w->whereHas('degree', function ($dq) use ($degree) {
                        $dq->where('name', $degree)
                            ->orWhere('slug', $degree)
                            ->orWhere('name_ar', $degree);
                    });
                }
            });
        }

        // Field of study via program category
        if ($request->filled('field')) {
            $field = $request->input('field');
            $query->whereHas('program.category', function ($cq) use ($field) {
                if (is_numeric($field)) {
                    $cq->where('id', $field);
                } else {
                    $cq->where('slug', $field)
                        ->orWhere('name_en', $field)
                        ->orWhere('name_ar', $field);
                }
            });
        }

        $fundingType = $request->input('funding_type', $request->input('funding'));
        if ($fundingType) {
            $query->where('funding_type', $fundingType);
        }

        if ($request->boolean('covers_tuition') || $request->input('covers_tuition') === '1') {
            $query->where('covers_tuition', true);
        }
        if ($request->boolean('covers_living') || $request->input('covers_living') === '1') {
            $query->where('covers_living', true);
        }
        if ($request->boolean('covers_airfare') || $request->input('covers_airfare') === '1') {
            $query->where('covers_airfare', true);
        }
        if ($request->boolean('covers_insurance') || $request->input('covers_insurance') === '1') {
            $query->where('covers_health_insurance', true);
        }

        if ($request->filled('deadline')) {
            $deadline = $request->input('deadline');
            $now = now();

            switch ($deadline) {
                case 'upcoming':
                    $query->where('application_deadline', '>', $now)
                        ->where('is_rolling_deadline', false);
                    break;
                case 'this_month':
                    $query->where('application_deadline', '>', $now)
                        ->where('application_deadline', '<=', $now->copy()->endOfMonth())
                        ->where('is_rolling_deadline', false);
                    break;
                case 'next_3_months':
                    $query->where('application_deadline', '>', $now)
                        ->where('application_deadline', '<=', $now->copy()->addMonths(3))
                        ->where('is_rolling_deadline', false);
                    break;
                case 'urgent':
                    $query->where('application_deadline', '>', $now)
                        ->where('application_deadline', '<=', $now->copy()->addDays(30))
                        ->where('is_rolling_deadline', false);
                    break;
                case '7_days':
                    $query->where('application_deadline', '>', $now)
                        ->where('application_deadline', '<=', $now->copy()->addDays(7))
                        ->where('is_rolling_deadline', false);
                    break;
            }
        }

        if ($request->filled('gpa_min')) {
            $gpaMin = (float) $request->input('gpa_min');
            $query->where(function ($w) use ($gpaMin) {
                $w->whereNull('gpa_minimum')
                    ->orWhere('gpa_minimum', '<=', $gpaMin);
            });
        }

        if ($request->has('english_required') && $request->input('english_required') !== '') {
            $query->where('english_required', $request->boolean('english_required'));
        }

        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'deadline':
                $query->orderByRaw('application_deadline IS NULL')
                    ->orderBy('application_deadline', 'asc');
                break;
            case 'views':
            case 'popularity':
                $query->orderByDesc('views_count');
                break;
            case 'saves':
                $query->orderByDesc('saves_count');
                break;
            case 'latest':
            default:
                $query->orderByDesc('created_at');
                break;
        }

        $scholarships = $query->paginate(12)->withQueryString();

        $countries = Country::whereHas('scholarships', fn ($q) => $q->published())
            ->orderBy('name_en')
            ->get(['id', 'name_en', 'name_ar', 'slug']);

        $degrees = Degree::whereHas('scholarships', fn ($q) => $q->published())
            ->orderBy('level')
            ->orderBy('name')
            ->get(['id', 'name', 'name_ar', 'slug']);

        $fields = ProgramCategory::query()
            ->whereIn('id', function ($sub) {
                $sub->select('programs.category_id')
                    ->from('programs')
                    ->join('scholarships', 'scholarships.program_id', '=', 'programs.id')
                    ->whereNull('scholarships.deleted_at')
                    ->where('scholarships.status', 'published')
                    ->whereNotNull('programs.category_id');
            })
            ->orderBy('name_en')
            ->get(['id', 'name_en', 'name_ar', 'slug']);

        if ($fields->isEmpty()) {
            $fields = ProgramCategory::orderBy('name_en')->get(['id', 'name_en', 'name_ar', 'slug']);
        }

        return view('scholarships.index', compact('scholarships', 'countries', 'degrees', 'fields'));
    }

    public function show($slug)
    {
        $scholarship = Scholarship::with(['country', 'degree', 'university', 'program.category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $scholarship->incrementViews();

        $related = Scholarship::with(['country', 'degree', 'university'])
            ->published()
            ->where('id', '!=', $scholarship->id)
            ->where(function ($q) use ($scholarship) {
                $q->where('country_id', $scholarship->country_id)
                    ->orWhere('degree_id', $scholarship->degree_id)
                    ->orWhere('funding_type', $scholarship->funding_type);
            })
            ->orderByDesc('views_count')
            ->limit(4)
            ->get();

        if ($related->count() < 3) {
            $extra = Scholarship::with(['country', 'degree', 'university'])
                ->published()
                ->where('id', '!=', $scholarship->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByDesc('is_featured')
                ->orderByDesc('created_at')
                ->limit(4 - $related->count())
                ->get();
            $related = $related->concat($extra);
        }

        return view('scholarships.show', compact('scholarship', 'related'));
    }
}
