@extends('layouts.app')

@section('title', 'UrbanLegendDB - Discover Local Folklore')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-4">UrbanLegendDB</h1>
        <p class="text-xl text-gray-400 mb-8">Discover and share local myths, haunted places, and urban legends</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('legends.index') }}" class="bg-purple-600 hover:bg-purple-700 px-6 py-3 rounded-lg font-medium transition">Explore Legends</a>
            @auth
                <a href="{{ route('legends.create') }}" class="bg-green-600 hover:bg-green-700 px-6 py-3 rounded-lg font-medium transition">Submit Legend</a>
            @else
                <a href="{{ route('register') }}" class="bg-green-600 hover:bg-green-700 px-6 py-3 rounded-lg font-medium transition">Join Now</a>
            @endauth
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 text-center border border-gray-700 hover:border-purple-500 transition-all duration-300 shadow-lg hover:shadow-purple-500/20">
            <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Geolocated Map</h3>
            <p class="text-gray-400">Explore legends pinned on an interactive map</p>
        </div>
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 text-center border border-gray-700 hover:border-purple-500 transition-all duration-300 shadow-lg hover:shadow-purple-500/20">
            <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">{{ $totalLegends }} Legends</h3>
            <p class="text-gray-400">Discover stories from around the world</p>
        </div>
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 text-center border border-gray-700 hover:border-purple-500 transition-all duration-300 shadow-lg hover:shadow-purple-500/20">
            <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Cultural Heritage</h3>
            <p class="text-gray-400">Preserve local folklore and traditions</p>
        </div>
    </div>

    @if($popularLegends->count() > 0)
    <div class="mb-12">
        <h2 class="text-2xl font-bold mb-6">Popular Legends</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($popularLegends as $legend)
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
                    <p class="text-gray-400 text-sm mb-2">{{ $legend->location_name }}</p>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-purple-400">{{ $legend->category->name }}</span>
                        <span class="text-gray-500">{{ $legend->views_count }} views</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($recentLegends->count() > 0)
    <div class="mb-12">
        <h2 class="text-2xl font-bold mb-6">Recent Additions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recentLegends as $legend)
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
                    <p class="text-gray-400 text-sm mb-2">{{ $legend->location_name }}</p>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-purple-400">{{ $legend->category->name }}</span>
                        <span class="text-gray-500">{{ $legend->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($categories->count() > 0)
    <div>
        <h2 class="text-2xl font-bold mb-6">Browse by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
            <a href="{{ route('legends.index', ['category' => $category->id]) }}" class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-6 text-center hover:from-gray-750 hover:to-gray-800 transition-all duration-300 border border-gray-700 hover:border-purple-500 shadow-md hover:shadow-lg group">
                <div class="text-4xl mb-3 group-hover:scale-110 transition-transform duration-300">{{ $category->icon ?? '' }}</div>
                <div class="font-semibold text-lg mb-1 group-hover:text-purple-400 transition-colors">{{ $category->name }}</div>
                <div class="text-sm text-gray-400">{{ $category->legends_count }} legends</div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

