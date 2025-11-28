@extends('layouts.app')

@section('title', 'Alamat - Discover Local Folklore')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="relative text-center mb-16 pt-12 pb-12 animate-fadeInUp">
        <h1 class="text-7xl font-black mb-6 bg-gradient-to-r from-blue-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent drop-shadow-2xl animate-fadeIn">
            Alamat
        </h1>
        <p class="text-xl text-white mb-8 max-w-3xl mx-auto leading-relaxed font-medium">
            Explore the mysteries of the Philippines through interactive maps and captivating stories
        </p>
        <div class="flex justify-center gap-4 mb-12">
            <a href="{{ route('legends.index') }}" class="bg-purple-600 hover:bg-purple-700 px-10 py-4 rounded-xl font-bold text-lg transition-all shadow-2xl hover:shadow-purple-500/50 transform hover:scale-105">Explore Legends</a>
            @auth
                <a href="{{ route('legends.create') }}" class="bg-blue-600 hover:bg-blue-700 px-10 py-4 rounded-xl font-bold text-lg transition-all shadow-2xl hover:shadow-blue-500/50 transform hover:scale-105">Submit Legend</a>
            @else
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 px-10 py-4 rounded-xl font-bold text-lg transition-all shadow-2xl hover:shadow-blue-500/50 transform hover:scale-105">Join Now</a>
            @endauth
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
        <div class="bg-slate-800 rounded-2xl p-10 text-center border border-blue-800/50 hover:border-purple-600/50 transition-all duration-300 shadow-2xl hover:shadow-purple-500/30 hover:scale-105 group">
            <div class="w-24 h-24 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl group-hover:shadow-purple-500/50 transition-all">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold mb-3 text-white">Geolocated Map</h3>
            <p class="text-gray-300 leading-relaxed">Explore legends pinned on an interactive map</p>
        </div>
        <div class="bg-slate-800 rounded-2xl p-10 text-center border border-blue-800/50 hover:border-purple-600/50 transition-all duration-300 shadow-2xl hover:shadow-purple-500/30 hover:scale-105 group">
            <div class="w-24 h-24 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl group-hover:shadow-purple-500/50 transition-all">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold mb-3 text-white">{{ $totalLegends }} Legends</h3>
            <p class="text-gray-300 leading-relaxed">Discover stories from around the Philippines</p>
        </div>
        <div class="bg-slate-800 rounded-2xl p-10 text-center border border-blue-800/50 hover:border-purple-600/50 transition-all duration-300 shadow-2xl hover:shadow-purple-500/30 hover:scale-105 group">
            <div class="w-24 h-24 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl group-hover:shadow-purple-500/50 transition-all">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold mb-3 text-white">Cultural Heritage</h3>
            <p class="text-gray-300 leading-relaxed">Preserve local folklore and traditions</p>
        </div>
    </div>

    @if($popularLegends->count() > 0)
    <div class="mb-20">
        <h2 class="text-4xl font-bold mb-12 text-center text-white">Popular Legends</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($popularLegends as $legend)
            <a href="{{ route('legends.show', $legend) }}" class="bg-slate-800 rounded-2xl overflow-hidden hover:bg-slate-700 transition-all duration-300 group border border-blue-800/50 hover:border-purple-600/50 shadow-2xl hover:shadow-purple-500/30 hover:scale-[1.02]">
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
                    <div class="relative overflow-hidden">
                        <img src="{{ $imageUrl }}" alt="{{ $legend->title }}" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>
                    </div>
                @else
                    <div class="w-full h-56 bg-slate-700 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/30 via-purple-600/20 to-indigo-600/30"></div>
                        <x-category-icon :category="$legend->category" class="relative z-10 w-20 h-20 opacity-40" />
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-3 group-hover:text-purple-400 transition text-white line-clamp-2">{{ $legend->title }}</h3>
                    <p class="text-gray-400 text-sm mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $legend->location_name }}
                    </p>
                    <div class="flex items-center justify-between text-sm">
                        <span class="px-3 py-1 bg-purple-600/20 text-purple-400 rounded-full font-medium border border-purple-600/30">{{ $legend->category->name }}</span>
                        <span class="text-gray-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            {{ $legend->views_count }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($recentLegends->count() > 0)
    <div class="mb-20">
        <h2 class="text-4xl font-bold mb-12 text-center text-white">Recent Additions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($recentLegends as $legend)
            <a href="{{ route('legends.show', $legend) }}" class="bg-slate-800 rounded-2xl overflow-hidden hover:bg-slate-700 transition-all duration-300 group border border-blue-800/50 hover:border-purple-600/50 shadow-2xl hover:shadow-purple-500/30 hover:scale-[1.02]">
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
                    <div class="relative overflow-hidden">
                        <img src="{{ $imageUrl }}" alt="{{ $legend->title }}" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>
                    </div>
                @else
                    <div class="w-full h-56 bg-slate-700 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/30 via-purple-600/20 to-indigo-600/30"></div>
                        <x-category-icon :category="$legend->category" class="relative z-10 w-20 h-20 opacity-40" />
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-3 group-hover:text-purple-400 transition text-white line-clamp-2">{{ $legend->title }}</h3>
                    <p class="text-gray-400 text-sm mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $legend->location_name }}
                    </p>
                    <div class="flex items-center justify-between text-sm">
                        <span class="px-3 py-1 bg-purple-600/20 text-purple-400 rounded-full font-medium border border-purple-600/30">{{ $legend->category->name }}</span>
                        <span class="text-gray-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $legend->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($categories->count() > 0)
    <div class="mb-12">
        <h2 class="text-4xl font-bold mb-12 text-center text-white">Browse by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('legends.index', ['category' => $category->id]) }}" class="bg-slate-800 rounded-2xl p-8 text-center hover:bg-slate-800/90 transition-all duration-300 border border-blue-800/50 hover:border-purple-600/50 shadow-xl hover:shadow-purple-500/30 hover:scale-105 group">
                <div class="w-16 h-16 mx-auto mb-4 text-purple-400 group-hover:text-purple-300 group-hover:scale-110 transition-all duration-300">
                    <x-category-icon :category="$category" />
                </div>
                <div class="font-bold text-lg mb-2 group-hover:text-purple-400 transition-colors text-white">{{ $category->name }}</div>
                <div class="text-sm text-gray-400">{{ $category->legends_count }} legends</div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
