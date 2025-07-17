<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
         if(User::count() == 0)
        User::create([
            'name' => 'mugabo',
            'email' => 'cybarox@gmain.com',
            'email_verified_at' => now(),
            'password' => Hash::make('mugabo@giit'),
            'remember_token' => Str::random(10),
        ]);

    }
}
