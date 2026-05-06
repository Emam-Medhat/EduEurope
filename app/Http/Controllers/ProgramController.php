<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Program;
use App\Models\Country;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $categories = [
            ['name' => 'Engineering', 'count' => '1,200+', 'icon' => 'cog', 'color' => 'text-blue-600 bg-blue-50', 'border' => 'border-blue-100', 'shadow' => 'shadow-blue-900/5' ],
            ['name' => 'Medicine & Health', 'count' => '850+', 'icon' => 'heart', 'color' => 'text-rose-600 bg-rose-50', 'border' => 'border-rose-100', 'shadow' => 'shadow-rose-900/5' ],
            ['name' => 'Business & Economics', 'count' => '2,400+', 'icon' => 'chart-bar', 'color' => 'text-amber-600 bg-amber-50', 'border' => 'border-amber-100', 'shadow' => 'shadow-amber-900/5' ],
            ['name' => 'Information Technology', 'count' => '1,800+', 'icon' => 'laptop-code', 'color' => 'text-indigo-600 bg-indigo-50', 'border' => 'border-indigo-100', 'shadow' => 'shadow-indigo-900/5' ],
            ['name' => 'Arts & Humanities', 'count' => '900+', 'icon' => 'palette', 'color' => 'text-purple-600 bg-purple-50', 'border' => 'border-purple-100', 'shadow' => 'shadow-purple-900/5' ],
            ['name' => 'Natural Sciences', 'count' => '1,100+', 'icon' => 'microscope', 'color' => 'text-emerald-600 bg-emerald-50', 'border' => 'border-emerald-100', 'shadow' => 'shadow-emerald-900/5' ],
            ['name' => 'Social Sciences', 'count' => '1,300+', 'icon' => 'users', 'color' => 'text-sky-600 bg-sky-50', 'border' => 'border-sky-100', 'shadow' => 'shadow-sky-900/5' ],
            ['name' => 'Law', 'count' => '450+', 'icon' => 'gavel', 'color' => 'text-slate-600 bg-slate-50', 'border' => 'border-slate-100', 'shadow' => 'shadow-slate-900/5' ],
        ];

        // Mock programs for listing
        $featuredPrograms = [
            ['id' => 1, 'title' => 'M.Sc. in Artificial Intelligence', 'university' => 'Technical University of Munich', 'country' => 'Germany', 'duration' => '2 Years', 'level' => 'Master', 'fee' => 'Free', 'rating' => 4.9],
            ['id' => 2, 'title' => 'B.A. in International Business', 'university' => 'University of Amsterdam', 'country' => 'Netherlands', 'duration' => '3 Years', 'level' => 'Bachelor', 'fee' => '€2,300/yr', 'rating' => 4.8],
            ['id' => 3, 'title' => 'M.A. in Digital Media Art', 'university' => 'Politecnico di Milano', 'country' => 'Italy', 'duration' => '2 Years', 'level' => 'Master', 'fee' => '€3,500/yr', 'rating' => 4.7],
            ['id' => 4, 'title' => 'Ph.D. in Quantum Computing', 'university' => 'ETH Zurich', 'country' => 'Switzerland', 'duration' => '4 Years', 'level' => 'PhD', 'fee' => 'Free', 'rating' => 5.0],
        ];

        return view('programs', compact('categories', 'featuredPrograms'));
    }
}
