<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuildMembersTableSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\GuildMember::factory(10)->create();
    }
}
