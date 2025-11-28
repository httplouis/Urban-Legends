@extends('layouts.app')

@section('title', $legend->title . ' - Alamat')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-slate-800 rounded-2xl overflow-hidden border border-blue-800/50 shadow-2xl">
        @php
            $imageUrl = null;
            if ($legend->image_path) {
                if (str_starts_with($legend->image_path, 'http')) {
                    $imageUrl = $legend->image_path;
                } elseif (str_starts_with($legend->image_path, 'images/')) {
                    $imageUrl = asset($legend->image_path);
                    // Try alternative path if file doesn't exist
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
                <img src="{{ $imageUrl }}" alt="{{ $legend->title }}" class="w-full h-[500px] object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent"></div>
            </div>
        @else
            <div class="w-full h-[500px] bg-slate-700 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/30 via-purple-600/20 to-indigo-600/30"></div>
                <x-category-icon :category="$legend->category" class="relative z-10 w-32 h-32 opacity-30" />
            </div>
        @endif

        <div class="p-8">
            <div class="flex items-center justify-between mb-6">
                <div class="flex flex-wrap gap-3">
                    <span class="inline-block px-4 py-2 bg-purple-600/20 text-purple-400 rounded-full text-sm font-semibold border border-purple-600/30">{{ $legend->category->name }}</span>
                    @if($legend->type)
                        <span class="inline-block px-4 py-2 bg-slate-700/50 text-gray-300 rounded-full text-sm font-medium border border-blue-800/50">{{ $legend->type }}</span>
                    @endif
                </div>
                <div class="text-sm text-gray-400 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    <span class="font-semibold">{{ $legend->views_count }} views</span>
                </div>
            </div>

            <h1 class="text-4xl font-bold mb-6 text-white">{{ $legend->title }}</h1>
            
            <div class="mb-6 flex items-center space-x-3 p-4 bg-slate-900/50 rounded-xl border border-blue-800/50">
                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <p class="text-gray-300 text-lg font-medium">{{ $legend->location_name }}</p>
            </div>

            <div class="mb-8">
                <p class="text-gray-300 leading-relaxed text-lg whitespace-pre-line">{{ $legend->description }}</p>
            </div>

            @if($legend->source)
                <div class="mb-8 p-5 bg-slate-900/50 rounded-xl border border-blue-800/50">
                    <p class="text-sm text-gray-400 mb-1">Source:</p>
                    <p class="text-gray-300 font-medium">{{ $legend->source }}</p>
                </div>
            @endif

            <div id="map" class="h-80 mb-8 rounded-xl border-2 border-blue-800/50 shadow-xl"></div>

            <div class="flex items-center justify-between pt-6 border-t border-blue-800/50">
                <div class="text-sm text-gray-400">
                    <p class="mb-1">Submitted by <span class="text-gray-300 font-semibold">{{ $legend->user->name }}</span></p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $legend->created_at->format('F j, Y') }}
                    </p>
                </div>
                @if($legend->canEdit())
                    <div class="flex space-x-3">
                        <a href="{{ route('legends.edit', $legend) }}" class="px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 rounded-xl text-sm font-semibold transition-all shadow-lg hover:shadow-blue-500/50">Edit</a>
                        <form method="POST" action="{{ route('legends.destroy', $legend) }}" onsubmit="return confirm('Are you sure you want to delete this legend?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-5 py-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 rounded-xl text-sm font-semibold transition-all shadow-lg hover:shadow-red-500/50">Delete</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($relatedLegends->count() > 0)
    <div class="mt-12">
        <h2 class="text-3xl font-bold mb-8 text-center text-white">Related Legends</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($relatedLegends as $related)
            @php
                $relatedImageUrl = null;
                if ($related->image_path) {
                    if (str_starts_with($related->image_path, 'http')) {
                        $relatedImageUrl = $related->image_path;
                    } elseif (str_starts_with($related->image_path, 'images/')) {
                        $relatedImageUrl = asset($related->image_path);
                        if (!file_exists(public_path($related->image_path))) {
                            $altPath = str_replace('images/legends/', 'images/images/', $related->image_path);
                            if (file_exists(public_path($altPath))) {
                                $relatedImageUrl = asset($altPath);
                            }
                        }
                    } else {
                        $relatedImageUrl = asset('storage/' . $related->image_path);
                    }
                }
            @endphp
            <a href="{{ route('legends.show', $related) }}" class="bg-slate-800 rounded-2xl overflow-hidden hover:bg-slate-800/90 transition-all duration-300 group border border-blue-800/50 hover:border-purple-600/50 shadow-xl hover:shadow-purple-500/30 hover:scale-[1.02]">
                @if($relatedImageUrl)
                    <div class="relative overflow-hidden">
                        <img src="{{ $relatedImageUrl }}" alt="{{ $related->title }}" class="w-full h-40 object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>
                    </div>
                @else
                    <div class="w-full h-40 bg-slate-700 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/30 via-purple-600/20 to-indigo-600/30"></div>
                        <x-category-icon :category="$related->category" class="relative z-10 w-12 h-12 opacity-40" />
                    </div>
                @endif
                <div class="p-5">
                    <h3 class="font-bold text-lg group-hover:text-purple-400 transition text-white mb-2">{{ $related->title }}</h3>
                    <p class="text-gray-400 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $related->location_name }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('map', { preferCanvas: true }).setView([{{ $legend->latitude }}, {{ $legend->longitude }}], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        className: 'dark-map'
    }).addTo(map);

    L.marker([{{ $legend->latitude }}, {{ $legend->longitude }}]).addTo(map)
        .bindPopup('<b>{{ $legend->title }}</b><br>{{ $legend->location_name }}')
        .openPopup();
});
</script>
@endsection
