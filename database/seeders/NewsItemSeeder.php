<?php

namespace Database\Seeders;

use App\Models\NewsItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {




        $titles = [
            'Breaking News: Major Event Occurs',
            'New Technology Revolutionizes Industry',
            'Local Community Achieves Milestone',
            'Global Summit Reaches Historic Agreement',
            'Scientific Breakthrough Announced'
        ];

        foreach ($titles as $title) {
            NewsItem::create([
                'title' => $title,
                'summary' => fake()->paragraph(3),
                'content' => fake()->paragraphs(10, true),
                'author' => fake()->optional()->name,
                'image' => fake()->optional()->imageUrl(800, 400, 'news'),
                'date' => fake()->dateTimeBetween('-1 year', 'now'),
            ]);
        }

    }
}
