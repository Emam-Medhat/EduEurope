<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $query = Country::active()
            ->select(['id', 'name_en', 'name_ar', 'slug', 'code', 'region', 'universities_count', 'scholarships_count', 'flag_url'])
            ->orderBy('universities_count', 'desc');

        $countries = $query->paginate(12);

        return response()->json([
            'status' => 'success',
            'data' => $countries
        ]);
    }

    public function show($slug)
    {
        $country = Country::active()
            ->where('slug', $slug)
            ->with(['universities' => function($q) {
                $q->published()->orderBy('qs_ranking', 'asc')->take(5);
            }])
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $country
        ]);
    }
}
