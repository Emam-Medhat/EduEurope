<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\University;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $results = collect();

        if ($q) {
            $countries = Country::where('name_en', 'like', "%{$q}%")
                ->orWhere('region', 'like', "%{$q}%")
                ->get()
                ->map(function($item) {
                    $item->type = 'country';
                    return $item;
                });

            $universities = University::with('country')
                ->where('name_en', 'like', "%{$q}%")
                ->orWhere('city', 'like', "%{$q}%")
                ->get()
                ->map(function($item) {
                    $item->type = 'university';
                    return $item;
                });

            $scholarships = Scholarship::with('country')
                ->where('title', 'like', "%{$q}%")
                ->orWhere('provider_name', 'like', "%{$q}%")
                ->get()
                ->map(function($item) {
                    $item->type = 'scholarship';
                    return $item;
                });

            $results = $results->concat($countries)
                ->concat($universities)
                ->concat($scholarships);
        }

        return view('search', compact('results', 'q'));
    }
}
