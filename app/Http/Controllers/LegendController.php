<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Legend;
use App\Models\LegendView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LegendController extends Controller
{
    public function index(Request $request)
    {
        $query = Legend::with(['category', 'user'])->approved();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $legends = $query->latest()->paginate(12);
        $categories = Category::all();

        if ($request->expectsJson()) {
            return response()->json($legends);
        }

        return view('legends.index', compact('legends', 'categories'));
    }

    public function myLegends(Request $request)
    {
        $user = $request->user();

        $legends = Legend::with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);

        return view('legends.my_legends', compact('legends'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('legends.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location_name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'category_id' => 'required|exists:categories,id',
            'type' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'source' => 'nullable|string|max:255',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('legends', 'public');
        }

        $legend = Legend::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location_name' => $validated['location_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'category_id' => $validated['category_id'],
            'type' => $validated['type'] ?? null,
            'image_path' => $imagePath,
            'source' => $validated['source'] ?? null,
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('legends.show', $legend)->with('success', 'Legend submitted successfully! It will be reviewed by an admin.');
    }

    public function show(Legend $legend)
    {
        if ($legend->status !== 'approved' && !auth()->user()?->isAdmin() && $legend->user_id !== auth()->id()) {
            abort(404);
        }

        $view = LegendView::create([
            'legend_id' => $legend->id,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'viewed_at' => now(),
        ]);

        $legend->incrementViews();

        $relatedLegends = Legend::approved()
            ->where('category_id', $legend->category_id)
            ->where('id', '!=', $legend->id)
            ->limit(4)
            ->get();

        return view('legends.show', compact('legend', 'relatedLegends'));
    }

    public function edit(Legend $legend)
    {
        if (!$legend->canEdit()) {
            abort(403);
        }

        $categories = Category::all();
        return view('legends.edit', compact('legend', 'categories'));
    }

    public function update(Request $request, Legend $legend)
    {
        if (!$legend->canEdit()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location_name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'category_id' => 'required|exists:categories,id',
            'type' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'source' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($legend->image_path) {
                Storage::disk('public')->delete($legend->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('legends', 'public');
        }

        $legend->update($validated);

        return redirect()->route('legends.show', $legend)->with('success', 'Legend updated successfully!');
    }

    public function destroy(Legend $legend)
    {
        if (!$legend->canEdit()) {
            abort(403);
        }

        if ($legend->image_path) {
            Storage::disk('public')->delete($legend->image_path);
        }

        $legend->delete();

        return redirect()->route('legends.index')->with('success', 'Legend deleted successfully!');
    }
}

