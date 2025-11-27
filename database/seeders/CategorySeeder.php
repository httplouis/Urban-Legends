<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Haunted Places', 'slug' => 'haunted-places', 'icon' => '👻', 'description' => 'Locations known for paranormal activity'],
            ['name' => 'Urban Legends', 'slug' => 'urban-legends', 'icon' => '📖', 'description' => 'Modern folklore and myths'],
            ['name' => 'Cursed Locations', 'slug' => 'cursed-locations', 'icon' => '🔮', 'description' => 'Places believed to be cursed'],
            ['name' => 'Mythical Creatures', 'slug' => 'mythical-creatures', 'icon' => '🐉', 'description' => 'Stories of legendary beings'],
            ['name' => 'Historical Mysteries', 'slug' => 'historical-mysteries', 'icon' => '🏛️', 'description' => 'Unsolved historical events'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
                'description' => $cat['description'],
            ]);
        }
    }
}

