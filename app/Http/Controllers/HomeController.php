<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\University;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $isAr = app()->getLocale() === 'ar';

        $featuredScholarships = Scholarship::with(['university', 'country'])
            ->published()
            ->where('is_featured', true)
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        if ($featuredScholarships->count() < 6) {
            $extra = Scholarship::with(['university', 'country'])
                ->published()
                ->whereNotIn('id', $featuredScholarships->pluck('id'))
                ->orderByDesc('created_at')
                ->take(6 - $featuredScholarships->count())
                ->get();
            $featuredScholarships = $featuredScholarships->concat($extra);
        }

        $latestUniversities = University::with('country')
            ->where(fn($q) => $q->where('status', 'published')->orWhereNull('status'))
            ->where(fn($q) => $q->where('is_active', true)->orWhereNull('is_active'))
            ->orderByRaw('COALESCE(qs_ranking, 999999) ASC')
            ->take(8)
            ->get();

        $featuredCountries = Country::withCount(['universities', 'scholarships'])
            ->where(fn($q) => $q->where('is_active', true)->orWhereNull('is_active'))
            ->orderByDesc('scholarships_count')
            ->take(3)
            ->get();

        if ($featuredCountries->count() < 3) {
            $featuredCountries = Country::withCount(['universities', 'scholarships'])
                ->take(3)
                ->get();
        }

        $stats = [
            [
                'icon'  => 'award',
                'value' => Scholarship::published()->count(),
                'label' => $isAr ? 'منحة دراسية' : 'Scholarships',
            ],
            [
                'icon'  => 'building-2',
                'value' => University::where(fn($q) => $q->where('status', 'published')->orWhereNull('status'))->count(),
                'label' => $isAr ? 'جامعة' : 'Universities',
            ],
            [
                'icon'  => 'globe',
                'value' => Country::where(fn($q) => $q->where('is_active', true)->orWhereNull('is_active'))->count(),
                'label' => $isAr ? 'دولة' : 'Countries',
            ],
            [
                'icon'  => 'users',
                'value' => User::count(),
                'label' => $isAr ? 'طالب مسجل' : 'Registered Students',
            ],
        ];

        return view('index', compact(
            'featuredScholarships',
            'latestUniversities',
            'featuredCountries',
            'stats'
        ));
    }
}
