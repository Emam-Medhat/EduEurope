<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $stats = [
            ['val' => '100K+', 'label' => 'Monthly Users', 'icon' => 'users', 'color' => 'text-blue-600 bg-blue-50'],
            ['val' => '54', 'label' => 'Countries Covered', 'icon' => 'globe', 'color' => 'text-emerald-600 bg-emerald-50'],
            ['val' => '25K+', 'label' => 'Verified Programs', 'icon' => 'graduation-cap', 'color' => 'text-indigo-600 bg-indigo-50'],
            ['val' => '15K+', 'label' => 'Scholarships', 'icon' => 'award', 'color' => 'text-rose-600 bg-rose-50']
        ];

        $values = [
            [ 
                'title' => 'Radical Transparency', 
                'desc' => 'No hidden fees, no sponsored rankings. We provide direct access to official university data without filters or bias.', 
                'icon' => 'shield-check', 
                'color' => 'text-blue-600 bg-blue-50',
                'decoration' => 'bg-blue-100/50'
            ],
            [ 
                'title' => 'Student-First Design', 
                'desc' => 'Our platform is built by former international students who understand the friction and anxiety of the application process.', 
                'icon' => 'heart', 
                'color' => 'text-rose-600 bg-rose-50',
                'decoration' => 'bg-rose-100/50'
            ],
            [ 
                'title' => 'Data Sovereignty', 
                'desc' => 'Using advanced AI to extract, verify, and standardize data from thousands of official government and university sources.', 
                'icon' => 'zap', 
                'color' => 'text-amber-600 bg-amber-50',
                'decoration' => 'bg-amber-100/50'
            ]
        ];

        $team = [
            ['name' => 'Dr. Sarah Chen', 'role' => 'Academic Director', 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=400'],
            ['name' => 'Marcus Weber', 'role' => 'Lead Architect', 'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=400'],
            ['name' => 'Elena Rossi', 'role' => 'Student Success', 'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=400'],
            ['name' => 'Amir Al-Sayed', 'role' => 'Global Outreach', 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=400']
        ];

        return view('about', compact('stats', 'values', 'team'));
    }
}
