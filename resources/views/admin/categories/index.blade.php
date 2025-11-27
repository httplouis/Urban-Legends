@extends('layouts.app')

@section('title', 'Manage Categories - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Manage Categories</h1>
        <div class="flex space-x-4">
            <a href="{{ route('admin.categories.create') }}" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg font-medium transition">Create Category</a>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg font-medium transition">Back to Dashboard</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">{{ $category->icon ?? '📂' }}</div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 rounded text-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Are you sure? This will fail if there are legends in this category.')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 rounded text-sm">Delete</button>
                    </form>
                </div>
            </div>
            <h3 class="text-xl font-semibold mb-2">{{ $category->name }}</h3>
            @if($category->description)
                <p class="text-gray-400 text-sm mb-2">{{ $category->description }}</p>
            @endif
            <p class="text-sm text-gray-500">{{ $category->legends_count }} legends</p>
        </div>
        @endforeach
    </div>
</div>
@endsection

