<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin AlyaStore',
            'email' => 'admin@alyastore.com',
        ]);

        $categories = [
            ['name' => 'Streaming', 'slug' => 'streaming', 'description' => 'Aplikasi streaming music & video', 'icon' => 'https://cdn.simpleicons.org/spotify/1DB954'],
            ['name' => 'Editing', 'slug' => 'editing', 'description' => 'Aplikasi editing video & desain', 'icon' => 'https://cdn.simpleicons.org/capcut'],
            ['name' => 'AI', 'slug' => 'ai', 'description' => 'Layanan kecerdasan buatan premium', 'icon' => 'https://cdn.simpleicons.org/googlegemini'],
            ['name' => 'Edu', 'slug' => 'edu', 'description' => 'Aplikasi pendidikan & learning', 'icon' => 'https://cdn.simpleicons.org/duolingo/58CC02'],
            ['name' => 'Reading', 'slug' => 'reading', 'description' => 'Aplikasi baca novel & buku', 'icon' => 'https://cdn.simpleicons.org/wattpad'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $products = [
            ['category' => 'Editing', 'name' => 'Alight Motion', 'type' => 'Member', 'duration' => '1 Tahun', 'price' => 15000, 'icon' => 'https://icon.horse/icon/alightmotion.com'],
            ['category' => 'Edu', 'name' => 'Canva', 'type' => 'Member', 'duration' => '1 Bulan', 'price' => 2000, 'icon' => 'https://icon.horse/icon/canva.com'],
            ['category' => 'Edu', 'name' => 'Canva', 'type' => 'Owner', 'duration' => '1 Bulan', 'price' => 8000, 'icon' => 'https://icon.horse/icon/canva.com'],
            ['category' => 'Edu', 'name' => 'Canva Edu', 'type' => 'Lifetime', 'duration' => 'Lifetime', 'price' => 25000, 'icon' => 'https://icon.horse/icon/canva.com'],
            ['category' => 'Editing', 'name' => 'Capcut', 'type' => 'Member', 'duration' => '7 Hari', 'price' => 12000, 'icon' => 'https://icon.horse/icon/capcut.com'],
            ['category' => 'Edu', 'name' => 'Duolingo', 'type' => 'Famplan', 'duration' => '1 Bulan', 'price' => 4000, 'icon' => 'https://cdn.simpleicons.org/duolingo/58CC02'],
            ['category' => 'Reading', 'name' => 'Fizzo', 'type' => 'Sharing', 'duration' => '1 Bulan', 'price' => 5000, 'icon' => null],
            ['category' => 'AI', 'name' => 'Gemini AI', 'type' => 'Member', 'duration' => '1 Bulan', 'price' => 7500, 'icon' => 'https://cdn.simpleicons.org/googlegemini'],
            ['category' => 'Streaming', 'name' => 'Spotify', 'type' => 'Famplan', 'duration' => '1 Bulan', 'price' => 16000, 'icon' => 'https://cdn.simpleicons.org/spotify/1DB954'],
            ['category' => 'Streaming', 'name' => 'Spotify', 'type' => 'Famplan', 'duration' => '2 Bulan', 'price' => 25000, 'icon' => 'https://cdn.simpleicons.org/spotify/1DB954'],
            ['category' => 'Streaming', 'name' => 'Spotify', 'type' => 'Famplan', 'duration' => '3 Bulan', 'price' => 34000, 'icon' => 'https://cdn.simpleicons.org/spotify/1DB954'],
            ['category' => 'Streaming', 'name' => 'Viu', 'type' => 'Private', 'duration' => '1 Bulan', 'price' => 4000, 'icon' => 'https://icon.horse/icon/viu.com'],
            ['category' => 'Streaming', 'name' => 'Viu', 'type' => 'Private', 'duration' => '3 Bulan', 'price' => 10000, 'icon' => 'https://icon.horse/icon/viu.com'],
            ['category' => 'Streaming', 'name' => 'Viu', 'type' => 'Private', 'duration' => '1 Tahun', 'price' => 15000, 'icon' => 'https://icon.horse/icon/viu.com'],
            ['category' => 'Reading', 'name' => 'Wattpad', 'type' => 'Sharing', 'duration' => '1 Bulan', 'price' => 6000, 'icon' => 'https://cdn.simpleicons.org/wattpad'],
            ['category' => 'Streaming', 'name' => 'We TV', 'type' => 'Private', 'duration' => '1 Bulan', 'price' => 26000, 'icon' => 'https://icon.horse/icon/wetv.vip'],
            ['category' => 'Streaming', 'name' => 'YouTube', 'type' => 'Indplan', 'duration' => '1 Bulan', 'price' => 13000, 'icon' => 'https://cdn.simpleicons.org/youtube/FF0000'],
        ];

        foreach ($products as $prod) {
            $category = Category::where('slug', strtolower($prod['category']))->first();
            Product::create([
                'category_id' => $category->id,
                'name' => $prod['name'],
                'type' => $prod['type'],
                'duration' => $prod['duration'],
                'price' => $prod['price'],
                'icon' => $prod['icon'],
            ]);
        }
    }
}
