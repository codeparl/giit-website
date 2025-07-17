<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\EventItem::factory(10)->create();
    }
}
