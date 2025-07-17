<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewsItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\NewsItem::factory(10)->create();
    }
}
