<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {


        $this->call([
            UsersTableSeeder::class,
            StoriesTableSeeder::class,
            StaffTableSeeder::class,
            ProductsTableSeeder::class,
            PostsTableSeeder::class,
            NewsItemsTableSeeder::class,
            GuildMembersTableSeeder::class,
            GalleriesTableSeeder::class,
            FacilitiesTableSeeder::class,
            DepartmentsTableSeeder::class,
            AlumniTableSeeder::class,
            CoursesTableSeeder::class,
            EventItemsTableSeeder::class,
        ]);
    }
}
