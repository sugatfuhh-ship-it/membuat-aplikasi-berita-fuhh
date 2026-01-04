<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // categories
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology'],
            ['name' => 'Sports', 'slug' => 'sports'],
            ['name' => 'Entertainment', 'slug' => 'entertainment'],
            ['name' => 'Health', 'slug' => 'health'],
            ['name' => 'Business', 'slug' => 'business'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Users
        $admin = User::first(); 
        if(!$admin) {
             $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@admin.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }
        
        // Create some authors
        $authors = [];
        for ($i=1; $i <= 3; $i++) { 
             $authors[] = User::firstOrCreate(
                ['email' => "author$i@example.com"],
                [
                    'name' => "Author $i",
                    'password' => bcrypt('password'),
                    'role' => 'user',
                ]
            );
        }

        // Sample News Data
        $categoryModels = Category::all();
        
        $titles = [
            'The Future of AI is Here',
            'Championship Finals: A Game to Remember',
            'Top 10 Movies to Watch This Summer',
            'Healthy Habits for a Better Life',
            'Stock Market Hits Record Highs',
            'New Gadgets Released in 2026',
            'Local Team Wins Regional Cup',
            'Celebrity Visit Causes Stir',
            'Yoga Benefits for Mental Health',
            'Crypto Trends to Watch'
        ];

        foreach ($titles as $index => $title) {
            $category = $categoryModels->random();
            $author = $authors[array_rand($authors)];
            
            $news = News::create([
                'title' => $title,
                'slug' => Str::slug($title) . '-' . Str::random(5),
                'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p><p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>',
                'image' => 'https://loremflickr.com/640/480/' . $category->slug . '?random=' . Str::random(5),
                'category_id' => $category->id,
                'user_id' => $author->id,
                'status' => 'published',
            ]);

            // Add comments
            Comment::create([
                'news_id' => $news->id,
                'name' => 'Reader One',
                'email' => 'reader1@example.com',
                'content' => 'Great article! Very informative.',
                'is_approved' => true,
            ]);
             Comment::create([
                'news_id' => $news->id,
                'name' => 'Reader Two',
                'email' => 'reader2@example.com',
                'content' => 'I agree with the points made here.',
                'is_approved' => true,
            ]);
        }

        // Add Flood News with Image
        $floodCategory = Category::firstOrCreate(['slug' => 'disaster'], ['name' => 'Disaster']);
        News::create([
            'title' => 'Banjir Bandang Melanda Kota, Ribuan Warga Mengungsi',
            'slug' => 'banjir-bandang-melanda-kota-' . Str::random(5),
            'content' => '<p>Hujan deras yang mengguyur kota sejak semalam mengakibatkan banjir bandang di beberapa titik. Tim SAR gabungan telah dikerahkan untuk mengevakuasi warga yang terjebak. Ketinggian air dilaporkan mencapai 1.5 meter di beberapa kawasan pemukiman padat penduduk.</p><p>Pemerintah daerah telah menetapkan status tanggap darurat dan mendirikan dapur umum di posko pengungsian. Bantuan logistik mulai berdatangan dari berbagai pihak untuk meringankan beban para korban terdampak.</p>',
            'image' => 'news/flood.jpg',
            'category_id' => $floodCategory->id,
            'user_id' => $admin->id,
            'status' => 'published',
            'status' => 'published',
        ]);
    }
}
    

    