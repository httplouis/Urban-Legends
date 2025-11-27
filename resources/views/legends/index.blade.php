@extends('layouts.app')

@section('title', 'Legends - UrbanLegendDB')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <h1 class="text-3xl font-bold">Explore Legends</h1>
        @auth
            <a href="{{ route('legends.create') }}" class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded-lg font-medium transition">Submit New Legend</a>
        @endauth
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 sticky top-4 border border-gray-700 shadow-lg">
                <h2 class="text-lg font-semibold mb-4">Filters</h2>
                <form method="GET" action="{{ route('legends.index') }}" id="filterForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search legends..." class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Category</label>
                        <select name="category" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded-md font-medium transition">Apply Filters</button>
                    <a href="{{ route('legends.index') }}" class="block mt-2 text-center text-sm text-gray-400 hover:text-gray-300">Clear</a>
                </form>
            </div>
        </div>

        <div class="lg:col-span-3">
            <div id="map" class="h-96 mb-6 rounded-xl overflow-hidden border-2 border-gray-700 shadow-lg"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($legends as $legend)
                <a href="{{ route('legends.show', $legend) }}" class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden hover:from-gray-750 hover:to-gray-800 transition-all duration-300 group border border-gray-700 hover:border-purple-500 shadow-lg hover:shadow-xl hover:shadow-purple-500/20">
                    @if($legend->image_path)
                        @if(str_starts_with($legend->image_path, 'http'))
                            <img src="{{ $legend->image_path }}" alt="{{ $legend->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <img src="{{ asset('storage/' . $legend->image_path) }}" alt="{{ $legend->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        @endif
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-transparent"></div>
                            <div class="relative z-10 text-5xl opacity-30">{{ $legend->category->icon ?? '' }}</div>
                        </div>
                    @endif
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2 group-hover:text-purple-400 transition">{{ $legend->title }}</h3>
                        <p class="text-gray-400 text-sm mb-2 line-clamp-2">{{ Str::limit($legend->description, 100) }}</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-purple-400">{{ $legend->category->name }}</span>
                            <span class="text-gray-500">{{ $legend->views_count }} views</span>
                        </div>
                        <div class="mt-2 text-xs text-gray-500">{{ $legend->location_name }}</div>
                    </div>
                </a>
                @empty
                <div class="col-span-2 text-center py-12">
                    <p class="text-gray-400 text-lg">No legends found. Be the first to submit one!</p>
                </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $legends->links() }}
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('map').setView([14.5995, 120.9842], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    const legends = @json($legends->items());
    legends.forEach(function(legend) {
        const marker = L.marker([legend.latitude, legend.longitude]).addTo(map);
        marker.bindPopup(`
            <div class="text-gray-900">
                <h3 class="font-bold">${legend.title}</h3>
                <p class="text-sm">${legend.location_name}</p>
                <a href="/legends/${legend.id}" class="text-purple-600 hover:underline">View Details</a>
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

