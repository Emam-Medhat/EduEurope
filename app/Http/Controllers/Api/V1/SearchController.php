<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\Scholarship;
use App\Models\Country;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->input('q');
        
        if (empty($q)) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $universities = University::published()
            ->where('name_en', 'LIKE', "%{$q}%")
            ->orWhere('name_ar', 'LIKE', "%{$q}%")
            ->select(['id', 'name_en', 'name_ar', 'slug', 'logo_url'])
            ->take(5)
            ->get()
            ->map(fn($item) => array_merge($item->toArray(), ['type' => 'university']));

        $countries = Country::active()
            ->where('name_en', 'LIKE', "%{$q}%")
            ->orWhere('name_ar', 'LIKE', "%{$q}%")
            ->select(['id', 'name_en', 'name_ar', 'slug', 'flag_url'])
            ->take(3)
            ->get()
            ->map(fn($item) => array_merge($item->toArray(), ['type' => 'country']));

        return response()->json([
            'status' => 'success',
            'data' => $universities->concat($countries)
        ]);
    }
}
