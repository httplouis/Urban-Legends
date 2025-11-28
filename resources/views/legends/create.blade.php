@extends('layouts.app')

@section('title', 'Submit Legend - Alamat')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold mb-8 text-white">Submit a New Legend</h1>

    <form method="POST" action="{{ route('legends.store') }}" enctype="multipart/form-data" class="bg-slate-800 rounded-2xl p-8 border border-blue-800/50 shadow-2xl">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2 text-gray-300">Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white placeholder-gray-500 transition-all">
            @error('title')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2 text-gray-300">Description *</label>
            <textarea name="description" rows="6" required class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white placeholder-gray-500 transition-all">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-300">Category *</label>
                <select name="category_id" required class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white transition-all">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-300">Type</label>
                <input type="text" name="type" value="{{ old('type') }}" placeholder="e.g., Ghost Story, Cursed Location" class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white placeholder-gray-500 transition-all">
                @error('type')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2 text-gray-300">Location Name *</label>
            <input type="text" name="location_name" value="{{ old('location_name') }}" required class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white placeholder-gray-500 transition-all">
            @error('location_name')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2 text-gray-300">Select Location on Map *</label>
            <div id="map" class="h-64 rounded-xl border-2 border-blue-800/50 shadow-xl"></div>
            <p class="text-sm text-gray-400 mt-2">Click on the map to set the location</p>
            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', '14.5995') }}" required>
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', '120.9842') }}" required>
            @error('latitude')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
            @error('longitude')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2 text-gray-300">Image</label>
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white transition-all">
            @error('image')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2 text-gray-300">Source</label>
            <input type="text" name="source" value="{{ old('source') }}" placeholder="Where did you hear this legend?" class="w-full px-4 py-3 bg-slate-900/50 border border-blue-800/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-600/50 text-white placeholder-gray-500 transition-all">
            @error('source')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('legends.index') }}" class="px-6 py-3 bg-slate-700 hover:bg-slate-600 rounded-xl font-semibold transition-all shadow-lg">Cancel</a>
            <button type="submit" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 rounded-xl font-semibold transition-all shadow-lg hover:shadow-purple-500/50">Submit Legend</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lat = parseFloat(document.getElementById('latitude').value);
    const lng = parseFloat(document.getElementById('longitude').value);
    
    const map = L.map('map').setView([lat, lng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([lat, lng], {draggable: true}).addTo(map);

    map.on('click', function(e) {
        const newLat = e.latlng.lat;
        const newLng = e.latlng.lng;
        document.getElementById('latitude').value = newLat;
        document.getElementById('longitude').value = newLng;
        marker.setLatLng([newLat, newLng]);
    });

    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        document.getElementById('latitude').value = position.lat;
        document.getElementById('longitude').value = position.lng;
    });
});
</script>
@endsection

