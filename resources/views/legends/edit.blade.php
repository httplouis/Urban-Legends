@extends('layouts.app')

@section('title', 'Edit Legend - Alamat')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-6">Edit Legend</h1>

    <form method="POST" action="{{ route('legends.update', $legend) }}" enctype="multipart/form-data" class="bg-gray-800 rounded-lg p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Title *</label>
            <input type="text" name="title" value="{{ old('title', $legend->title) }}" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('title')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Description *</label>
            <textarea name="description" rows="6" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('description', $legend->description) }}</textarea>
            @error('description')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2">Category *</label>
                <select name="category_id" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $legend->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Type</label>
                <input type="text" name="type" value="{{ old('type', $legend->type) }}" placeholder="e.g., Ghost Story, Cursed Location" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                @error('type')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Location Name *</label>
            <input type="text" name="location_name" value="{{ old('location_name', $legend->location_name) }}" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('location_name')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Select Location on Map *</label>

            <div class="mb-3 flex gap-2">
                <input
                    type="text"
                    id="location-search"
                    class="flex-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 placeholder-gray-400"
                    placeholder="Search for a place, city, or address"
                >
            </div>

            <div id="map" class="h-64 rounded-lg border border-gray-600"></div>
            <p class="text-sm text-gray-400 mt-2">Click on the map or drag the marker to set the location, or use the search box above.</p>
            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $legend->latitude) }}" required>
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $legend->longitude) }}" required>
            @error('latitude')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
            @error('longitude')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Image</label>
            @if($legend->image_path)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $legend->image_path) }}" alt="Current image" class="h-32 w-auto rounded">
                    <p class="text-sm text-gray-400 mt-1">Current image</p>
                </div>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('image')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Source</label>
            <input type="text" name="source" value="{{ old('source', $legend->source) }}" placeholder="Where did you hear this legend?" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('source')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('legends.show', $legend) }}" class="px-6 py-2 bg-gray-700 hover:bg-gray-600 rounded-md font-medium transition">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 rounded-md font-medium transition">Update Legend</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const searchInput = document.getElementById('location-search');

    const lat = parseFloat(latInput.value);
    const lng = parseFloat(lngInput.value);
    
    const map = L.map('map').setView([lat, lng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([lat, lng], {draggable: true}).addTo(map);

    function updatePosition(newLat, newLng) {
        latInput.value = newLat;
        lngInput.value = newLng;
        marker.setLatLng([newLat, newLng]);
        map.setView([newLat, newLng], map.getZoom());
    }

    map.on('click', function(e) {
        updatePosition(e.latlng.lat, e.latlng.lng);
    });

    marker.on('dragend', function() {
        const position = marker.getLatLng();
        updatePosition(position.lat, position.lng);
    });

    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = searchInput.value.trim();
                if (!query) return;

                fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(results => {
                        if (results && results.length > 0) {
                            const result = results[0];
                            const newLat = parseFloat(result.lat);
                            const newLng = parseFloat(result.lon);
                            updatePosition(newLat, newLng);
                        }
                    })
                    .catch(error => {
                        console.error('Geocoding error:', error);
                    });
            }
        });
    }
});
</script>
@endsection
