@extends('layouts.app')

@section('title', 'Create Category - Admin')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-6">Create Category</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="bg-gray-800 rounded-lg p-6">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('name')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Icon (Emoji)</label>
            <input type="text" name="icon" value="{{ old('icon') }}" placeholder="👻" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            @error('icon')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 bg-gray-700 hover:bg-gray-600 rounded-md font-medium transition">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 rounded-md font-medium transition">Create Category</button>
        </div>
    </form>
</div>
@endsection

