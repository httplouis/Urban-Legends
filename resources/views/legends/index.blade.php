@extends('layouts.app')

@section('title', 'Legends - Alamat')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full overflow-x-hidden">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <h1 class="text-4xl font-bold text-white">Explore Legends</h1>
        @auth
            <a href="{{ route('legends.create') }}" class="bg-gradient-to-r from-green-600 via-green-700 to-green-800 hover:from-green-700 hover:via-green-800 hover:to-green-900 px-6 py-3 rounded-xl font-semibold transition-all shadow-lg hover:shadow-green-500/50 transform hover:scale-105">Submit New Legend</a>
        @endauth
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 w-full max-w-full">
        <div class="lg:col-span-1">
            <div class="bg-slate-800 rounded-2xl p-6 sticky top-24 border border-blue-800/50 shadow-2xl">
                <h2 class="text-xl font-bold mb-6 text-white">Filters</h2>
                <form method="GET" action="{{ route('legends.index') }}" id="filterForm">
                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2 text-gray-300">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search legends..." class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white placeholder-gray-500 transition-all">
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2 text-gray-300">Category</label>
                        <select name="category" class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white transition-all">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 px-4 py-3 rounded-xl font-semibold transition-all shadow-lg hover:shadow-purple-500/50 mb-3">Apply Filters</button>
                    <a href="{{ route('legends.index') }}" class="block text-center text-sm text-gray-400 hover:text-purple-400 transition-colors">Clear</a>
                </form>
            </div>
        </div>

        <div class="lg:col-span-3 min-w-0">
            <div id="map" class="h-[450px] mb-10 rounded-3xl overflow-hidden border-2 border-blue-800 shadow-xl w-full"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full min-w-0">
                @forelse($legends as $legend)
                <a href="{{ route('legends.show', $legend) }}" class="group bg-slate-800 rounded-3xl overflow-hidden hover:shadow-2xl transition-all duration-500 card-hover border-2 border-blue-800 hover:border-purple-600/50 shadow-xl w-full min-w-0">
                    @php
                        $imageUrl = null;
                        if ($legend->image_path) {
                            if (str_starts_with($legend->image_path, 'http')) {
                                $imageUrl = $legend->image_path;
                            } elseif (str_starts_with($legend->image_path, 'images/')) {
                                $imageUrl = asset($legend->image_path);
                                if (!file_exists(public_path($legend->image_path))) {
                                    $altPath = str_replace('images/legends/', 'images/images/', $legend->image_path);
                                    if (file_exists(public_path($altPath))) {
                                        $imageUrl = asset($altPath);
                                    }
                                }
                            } else {
                                $imageUrl = asset('storage/' . $legend->image_path);
                            }
                        }
                    @endphp
                    @if($imageUrl)
                        <div class="relative overflow-hidden h-60">
                            <img src="{{ $imageUrl }}" alt="{{ $legend->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                    @else
                        <div class="w-full h-60 bg-gradient-to-br from-blue-900 to-indigo-900 flex items-center justify-center relative overflow-hidden">
                            <x-category-icon :category="$legend->category" class="relative z-10 w-20 h-20 text-purple-400 opacity-40" />
                        </div>
                    @endif
                    <div class="p-7">
                        <h3 class="font-extrabold text-xl mb-3 group-hover:text-purple-400 transition-colors text-white line-clamp-2">{{ $legend->title }}</h3>
                        <p class="text-gray-400 text-sm mb-5 line-clamp-2 leading-relaxed">{{ Str::limit($legend->description, 120) }}</p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-4 py-1.5 bg-gradient-to-r from-purple-600/20 to-indigo-600/20 text-purple-400 rounded-full font-semibold text-sm border border-purple-600/30">{{ $legend->category->name }}</span>
                            <span class="text-gray-400 flex items-center gap-1.5 font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                {{ number_format($legend->views_count) }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-400 flex items-center gap-2 font-medium">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            {{ $legend->location_name }}
                        </div>
                    </div>
                </a>
                @empty
                <div class="lg:col-span-3 text-center py-12 bg-slate-800 rounded-3xl border border-blue-800/50 shadow-xl">
                    <p class="text-xl text-gray-400 mb-4">No legends found matching your criteria.</p>
                    <a href="{{ route('legends.index') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-lg hover:shadow-purple-500/50">View All Legends</a>
                </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $legends->links() }}
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('map', { preferCanvas: true }).setView([14.5995, 120.9842], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        className: 'dark-map'
    }).addTo(map);

    const legends = @json($legends->items());
    legends.forEach(function(legend) {
        const marker = L.marker([legend.latitude, legend.longitude]).addTo(map);
        marker.bindPopup(`
            <div class="text-gray-100">
                <h3 class="font-bold text-white">${legend.title}</h3>
                <p class="text-sm text-gray-300">${legend.location_name}</p>
                <a href="/legends/${legend.id}" class="text-purple-400 hover:text-purple-300 hover:underline">View Details</a>
            </div>
        `);
    });

    if (legends.length > 0) {
        const group = new L.featureGroup(legends.map(l => L.marker([l.latitude, l.longitude])));
        map.fitBounds(group.getBounds().pad(0.1));
    }
});
</script>
@endsection
