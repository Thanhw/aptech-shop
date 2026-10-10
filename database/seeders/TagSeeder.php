<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = ['hot', 'new', 'sale', 'freeship', 'chính hãng', 'giá rẻ',
                 'cao cấp', 'bền', 'đẹp', 'trending', 'limited', 'gaming',
                 'văn phòng', 'thể thao', 'outdoor', 'quà tặng', 'handmade'];

        foreach ($tags as $t) {
            Tag::create([
                'name' => $t,
                'slug' => Str::slug($t) . '-' . Str::random(3),
            ]);
        }
        $this->command->info('✓ Tags seeded');
    }
}