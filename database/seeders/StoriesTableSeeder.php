<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Story::factory(10)->create();
    }
}
