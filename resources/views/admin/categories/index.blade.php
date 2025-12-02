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
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline category-delete-form" data-category-name="{{ $category->name }}">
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

<div id="category-delete-modal"
     style="position:fixed; inset:0; width:100vw; height:100vh; display:none; z-index:9999; background:rgba(2,6,23,0.55); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);"
     aria-hidden="true">
    <div style="box-sizing:border-box; width:100%; height:100%; display:flex; align-items:center; justify-content:center; padding:1rem;">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6"
             role="dialog" aria-modal="true" aria-labelledby="category-delete-title">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-500/10 border border-red-500/40 text-red-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6h18M9 6v12m6-12v12M5 6l1 14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1l1-14" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 id="category-delete-title" class="text-lg font-semibold text-white">Delete category?</h2>
                    <p class="mt-1 text-sm text-gray-400">
                        This will attempt to delete the category <span id="category-delete-name" class="font-semibold text-red-300"></span>.
                        If there are legends in this category, the delete may fail.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="category-delete-cancel" class="px-4 py-2 rounded-xl border border-slate-600 bg-slate-800 text-sm font-medium text-gray-200 hover:bg-slate-700 transition">Cancel</button>
                <button type="button" id="category-delete-confirm" class="px-4 py-2 rounded-xl bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-sm font-semibold text-white shadow-lg hover:shadow-red-500/50 transition">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('category-delete-modal');
    const nameSpan = document.getElementById('category-delete-name');
    const cancelBtn = document.getElementById('category-delete-cancel');
    const confirmBtn = document.getElementById('category-delete-confirm');
    const forms = document.querySelectorAll('.category-delete-form');
    let currentForm = null;

    if (!modal || !cancelBtn || !confirmBtn || !forms.length) return;

    // Ensure modal is attached directly to body to avoid clipping / offset
    if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    function openModal(categoryName, form) {
        currentForm = form;
        nameSpan.textContent = categoryName;
        modal.style.display = 'block';
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        currentForm = null;
    }

    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!currentForm) {
                e.preventDefault();
                const name = form.getAttribute('data-category-name') || 'this category';
                openModal(name, form);
            }
        });
    });

    cancelBtn.addEventListener('click', function () {
        closeModal();
    });

    confirmBtn.addEventListener('click', function () {
        if (currentForm) {
            const formToSubmit = currentForm;
            closeModal();
            formToSubmit.submit();
        }
    });

    // Close when clicking the overlay background
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });
});
</script>

@endsection

