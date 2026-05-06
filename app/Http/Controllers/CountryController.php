<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::withCount(['universities', 'scholarships'])->get();
        return view('countries.index', compact('countries'));
    }

    public function show($slug)
    {
        $country = Country::with(['universities', 'scholarships'])
            ->withCount(['universities', 'scholarships'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('countries.show', compact('country'));
    }
}
