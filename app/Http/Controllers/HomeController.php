<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\University;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCountries = Country::withCount(['universities', 'scholarships'])
            ->take(3)
            ->get();

        $latestUniversities = University::with('country')
            ->orderBy('qs_ranking', 'asc')
            ->take(4)
            ->get();

        $stats = [
            [
                'label' => \App\Helpers\TranslationHelper::translate('home.stats.institutions'),
                'value' => Country::sum('universities_count') ?: '2,500+',
                'icon' => 'graduation-cap',
                'color' => 'text-primary'
            ],
            [
                'label' => \App\Helpers\TranslationHelper::translate('home.stats.scholarships'),
                'value' => Country::sum('scholarships_count') ?: '15,000+',
                'icon' => 'award',
                'color' => 'text-indigo-500'
            ],
            [
                'label' => \App\Helpers\TranslationHelper::translate('home.stats.destinations'),
                'value' => Country::count() ?: '54',
                'icon' => 'globe',
                'color' => 'text-emerald-500'
            ],
        ];

        return view('index', compact('featuredCountries', 'latestUniversities', 'stats'));
    }
}
