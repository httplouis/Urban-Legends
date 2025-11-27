<?php

namespace App\Http\Controllers;

use App\Models\Legend;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $stats = [
            'total_legends' => Legend::count(),
            'pending_legends' => Legend::pending()->count(),
            'approved_legends' => Legend::approved()->count(),
            'total_users' => User::count(),
            'total_views' => Legend::sum('views_count'),
            'total_categories' => Category::count(),
        ];

        $pendingLegends = Legend::with(['category', 'user'])->pending()->latest()->limit(10)->get();
        $popularLegends = Legend::approved()->popular()->limit(5)->get();
        $recentLegends = Legend::approved()->latest()->limit(5)->get();

        $categoryStats = Category::withCount('legends')->orderBy('legends_count', 'desc')->get();

        return view('admin.dashboard', compact('stats', 'pendingLegends', 'popularLegends', 'recentLegends', 'categoryStats'));
    }

    public function legends()
    {
        $legends = Legend::with(['category', 'user'])->latest()->paginate(20);
        return view('admin.legends.index', compact('legends'));
    }

    public function approveLegend(Legend $legend)
    {
        $legend->update(['status' => 'approved']);
        return back()->with('success', 'Legend approved successfully!');
    }

    public function rejectLegend(Legend $legend)
    {
        $legend->update(['status' => 'rejected']);
        return back()->with('success', 'Legend rejected.');
    }
}

