<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //create admin account if no any user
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
