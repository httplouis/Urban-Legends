<?php

namespace App\Http\Controllers;

use App\Models\Legend;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $popularLegends = Legend::approved()->popular()->limit(6)->get();
        $recentLegends = Legend::approved()->latest()->limit(6)->get();
        $categories = Category::withCount(['legends' => function($query) {
            $query->where('status', 'approved');
        }])->orderBy('legends_count', 'desc')->limit(6)->get();
        $totalLegends = Legend::approved()->count();

        return view('home', compact('popularLegends', 'recentLegends', 'categories', 'totalLegends'));
    }
}

