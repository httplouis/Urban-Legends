@extends('layouts.app')

@section('title', 'Manage Legends - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Manage Legends</h1>
        <a href="{{ route('admin.dashboard') }}" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg font-medium transition">Back to Dashboard</a>
    </div>

    <div class="bg-gray-800 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Views</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Author</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-gray-800 divide-y divide-gray-700">
                @foreach($legends as $legend)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-white">{{ $legend->title }}</div>
                        <div class="text-sm text-gray-400">{{ $legend->location_name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-purple-600">{{ $legend->category->name }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($legend->status === 'approved')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-600">Approved</span>
                        @elseif($legend->status === 'pending')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-600">Pending</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-600">Rejected</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $legend->views_count }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $legend->user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('legends.show', $legend) }}" class="text-blue-400 hover:text-blue-300">View</a>
                        @if($legend->status === 'pending')
                            <form method="POST" action="{{ route('admin.legends.approve', $legend) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-green-400 hover:text-green-300">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.legends.reject', $legend) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-red-400 hover:text-red-300">Reject</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $legends->links() }}
    </div>
</div>
@endsection

