<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $countries = Country::query()
            ->withCount(['universities', 'scholarships'])
            ->where(function ($q) {
                $q->where('is_active', true)->orWhereNull('is_active');
            })
            ->orderBy('name_en')
            ->get();

        $featured = $countries
            ->sortByDesc(fn ($c) => $c->scholarships_count ?? 0)
            ->take(6)
            ->values();

        if ($featured->isEmpty()) {
            $featured = $countries->where('is_featured', true)->take(6)->values();
        }

        $regions = $countries
            ->pluck('region')
            ->filter()
            ->map(fn ($r) => trim($r))
            ->unique()
            ->sort()
            ->values();

        $maxScholarships = max(1, (int) $countries->max('scholarships_count'));

        $activeRegion = $request->input('region');

        return view('countries.index', compact(
            'countries',
            'featured',
            'regions',
            'maxScholarships',
            'activeRegion'
        ));
    }

    public function show($slug)
    {
        $country = Country::with([
                'universities' => function ($q) {
                    $q->withCount('scholarships')
                      ->orderByRaw('COALESCE(qs_ranking, 999999) ASC')
                      ->limit(8);
                },
                'scholarships' => function ($q) {
                    $q->latest()->limit(8);
                },
            ])
            ->withCount(['universities', 'scholarships'])
            ->where('slug', $slug)
            ->firstOrFail();

        $livingCost = null;
        if (is_array($country->living_cost_estimate)) {
            $livingCost = $country->living_cost_estimate['monthly']
                ?? $country->living_cost_estimate['avg']
                ?? $country->living_cost_estimate['amount']
                ?? null;
        } elseif (is_numeric($country->living_cost_estimate)) {
            $livingCost = $country->living_cost_estimate;
        }

        return view('countries.show', compact('country', 'livingCost'));
    }
}
