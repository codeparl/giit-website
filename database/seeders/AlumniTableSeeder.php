<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlumniTableSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Alumnus::factory(10)->create();
    }
}
