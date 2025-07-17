<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GalleriesTableSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Gallery::factory(10)->create();
    }
}
