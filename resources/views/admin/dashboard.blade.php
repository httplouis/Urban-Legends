@extends('layouts.app')

@section('title', 'Admin Dashboard - UrbanLegendDB')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="text-3xl font-bold text-purple-400">{{ $stats['total_legends'] }}</div>
            <div class="text-gray-400 mt-2">Total Legends</div>
        </div>
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="text-3xl font-bold text-yellow-400">{{ $stats['pending_legends'] }}</div>
            <div class="text-gray-400 mt-2">Pending Approval</div>
        </div>
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="text-3xl font-bold text-green-400">{{ $stats['approved_legends'] }}</div>
            <div class="text-gray-400 mt-2">Approved</div>
        </div>
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="text-3xl font-bold text-blue-400">{{ $stats['total_users'] }}</div>
            <div class="text-gray-400 mt-2">Total Users</div>
        </div>
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="text-3xl font-bold text-pink-400">{{ $stats['total_views'] }}</div>
            <div class="text-gray-400 mt-2">Total Views</div>
        </div>
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="text-3xl font-bold text-indigo-400">{{ $stats['total_categories'] }}</div>
            <div class="text-gray-400 mt-2">Categories</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-800 rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">Pending Submissions</h2>
            @if($pendingLegends->count() > 0)
                <div class="space-y-4">
                    @foreach($pendingLegends as $legend)
                    <div class="bg-gray-700 rounded-lg p-4">
                        <h3 class="font-semibold mb-2">{{ $legend->title }}</h3>
                        <p class="text-sm text-gray-400 mb-2">{{ $legend->location_name }}</p>
                        <p class="text-sm text-gray-400 mb-3">By: {{ $legend->user->name }}</p>
                        <div class="flex space-x-2">
                            <form method="POST" action="{{ route('admin.legends.approve', $legend) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-green-600 hover:bg-green-700 rounded text-sm">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.legends.reject', $legend) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 rounded text-sm">Reject</button>
                            </form>
                            <a href="{{ route('legends.show', $legend) }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 rounded text-sm">View</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400">No pending submissions</p>
            @endif
        </div>

        <div class="bg-gray-800 rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">Popular Legends</h2>
            @if($popularLegends->count() > 0)
                <div class="space-y-4">
                    @foreach($popularLegends as $legend)
                    <div class="bg-gray-700 rounded-lg p-4">
                        <h3 class="font-semibold mb-1">{{ $legend->title }}</h3>
                        <p class="text-sm text-gray-400">{{ $legend->views_count }} views</p>
                        <a href="{{ route('legends.show', $legend) }}" class="text-purple-400 hover:text-purple-300 text-sm">View →</a>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400">No popular legends yet</p>
            @endif
        </div>
    </div>

    <div class="bg-gray-800 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Category Statistics</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($categoryStats as $category)
            <div class="bg-gray-700 rounded-lg p-4 text-center">
                <div class="text-2xl mb-2">{{ $category->icon ?? '📂' }}</div>
                <div class="font-semibold">{{ $category->name }}</div>
                <div class="text-sm text-gray-400">{{ $category->legends_count }} legends</div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="flex space-x-4">
        <a href="{{ route('admin.legends') }}" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-lg font-medium transition">Manage All Legends</a>
        <a href="{{ route('admin.categories.index') }}" class="bg-purple-600 hover:bg-purple-700 px-6 py-2 rounded-lg font-medium transition">Manage Categories</a>
    </div>
</div>
@endsection

