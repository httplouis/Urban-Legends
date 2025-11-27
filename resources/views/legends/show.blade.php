@extends('layouts.app')

@section('title', $legend->title . ' - UrbanLegendDB')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden border border-gray-700 shadow-2xl">
        @if($legend->image_path)
            @if(str_starts_with($legend->image_path, 'http'))
                <img src="{{ $legend->image_path }}" alt="{{ $legend->title }}" class="w-full h-96 object-cover">
            @else
                <img src="{{ asset('storage/' . $legend->image_path) }}" alt="{{ $legend->title }}" class="w-full h-96 object-cover">
            @endif
        @else
            <div class="w-full h-96 bg-gradient-to-br from-gray-700 via-gray-800 to-gray-900 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600/30 via-transparent to-purple-600/30"></div>
                <div class="relative z-10 text-8xl opacity-20">{{ $legend->category->icon ?? '' }}</div>
            </div>
        @endif

        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="inline-block px-3 py-1 bg-purple-600 rounded-full text-sm font-medium">{{ $legend->category->name }}</span>
                    @if($legend->type)
                        <span class="inline-block px-3 py-1 bg-gray-700 rounded-full text-sm ml-2">{{ $legend->type }}</span>
                    @endif
                </div>
                <div class="text-sm text-gray-400">
                    <span>{{ $legend->views_count }} views</span>
                </div>
            </div>

            <h1 class="text-3xl font-bold mb-4">{{ $legend->title }}</h1>
            
            <div class="mb-4 flex items-center space-x-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <p class="text-gray-400">{{ $legend->location_name }}</p>
            </div>

            <div class="mb-6">
                <p class="text-gray-300 leading-relaxed whitespace-pre-line">{{ $legend->description }}</p>
            </div>

            @if($legend->source)
                <div class="mb-6 p-4 bg-gray-700 rounded-lg">
                    <p class="text-sm text-gray-400">Source: <span class="text-gray-300">{{ $legend->source }}</span></p>
                </div>
            @endif

            <div id="map" class="h-64 mb-6 rounded-lg border border-gray-600"></div>

            <div class="flex items-center justify-between pt-4 border-t border-gray-700">
                <div class="text-sm text-gray-400">
                    <p>Submitted by <span class="text-gray-300">{{ $legend->user->name }}</span></p>
                    <p>{{ $legend->created_at->format('F j, Y') }}</p>
                </div>
                @if($legend->canEdit())
                    <div class="flex space-x-2">
                        <a href="{{ route('legends.edit', $legend) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-md text-sm font-medium transition">Edit</a>
                        <form method="POST" action="{{ route('legends.destroy', $legend) }}" onsubmit="return confirm('Are you sure you want to delete this legend?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-md text-sm font-medium transition">Delete</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($relatedLegends->count() > 0)
    <div class="mt-8">
        <h2 class="text-2xl font-bold mb-6">Related Legends</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($relatedLegends as $related)
            <a href="{{ route('legends.show', $related) }}" class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden hover:from-gray-750 hover:to-gray-800 transition-all duration-300 group border border-gray-700 hover:border-purple-500 shadow-lg hover:shadow-xl">
                @if($related->image_path)
                    @if(str_starts_with($related->image_path, 'http'))
                        <img src="{{ $related->image_path }}" alt="{{ $related->title }}" class="w-full h-32 object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <img src="{{ asset('storage/' . $related->image_path) }}" alt="{{ $related->title }}" class="w-full h-32 object-cover group-hover:scale-105 transition duration-300">
                    @endif
                @else
                    <div class="w-full h-32 bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-transparent"></div>
                        <div class="relative z-10 text-4xl opacity-30">{{ $related->category->icon ?? '' }}</div>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold group-hover:text-purple-400 transition">{{ $related->title }}</h3>
                    <p class="text-gray-400 text-sm mt-1">{{ $related->location_name }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('map').setView([{{ $legend->latitude }}, {{ $legend->longitude }}], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([{{ $legend->latitude }}, {{ $legend->longitude }}]).addTo(map)
        .bindPopup('<b>{{ $legend->title }}</b><br>{{ $legend->location_name }}')
        .openPopup();
});
</script>
@endsection

