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
        <img src="{{ $imageUrl }}" alt="{{ $legend->title }}" class="{{ $class ?? 'w-full h-56 object-cover' }} group-hover:scale-110 transition duration-500">
    </div>
@else
    <div class="{{ $class ?? 'w-full h-56' }} bg-gray-100 flex items-center justify-center relative overflow-hidden">
        <x-category-icon :category="$legend->category" class="relative z-10 {{ $iconSize ?? 'w-20 h-20' }} text-purple-300" />
    </div>
@endif

