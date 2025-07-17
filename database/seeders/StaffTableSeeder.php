<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffTableSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Staff::factory(10)->create();
    }
}
