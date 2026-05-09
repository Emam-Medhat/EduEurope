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
        $featuredScholarships = Scholarship::with('university', 'country')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $featuredUniversities = University::with('country')
            ->orderBy('qs_ranking', 'asc')
            ->take(6)
            ->get();

        $featuredCountries = Country::withCount(['universities', 'scholarships'])
            ->take(6)
            ->get();

        return view('index_modern', compact('featuredScholarships', 'featuredUniversities', 'featuredCountries'));
    }
}
