<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PostTableSeeder::class,
        ]);

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Data awal kategori dan teknologi untuk form project (Slide 52 & 82)
        $webCat = Category::firstOrCreate(
            ['slug' => 'web-application'],
            ['name' => 'Web Application']
        );

        $mobileCat = Category::firstOrCreate(
            ['slug' => 'mobile-application'],
            ['name' => 'Mobile Application']
        );

        $dbCat = Category::firstOrCreate(
            ['slug' => 'database'],
            ['name' => 'Database']
        );

        $designCat = Category::firstOrCreate(
            ['slug' => 'design'],
            ['name' => 'Design']
        );

        Technology::firstOrCreate(
            ['slug' => 'laravel'],
            ['name' => 'Laravel']
        );

        Technology::firstOrCreate(
            ['slug' => 'android-studio'],
            ['name' => 'Android Studio']
        );

        Technology::firstOrCreate(
            ['slug' => 'jetpack-compose'],
            ['name' => 'Jetpack Compose']
        );

        Technology::firstOrCreate(
            ['slug' => 'kotlin'],
            ['name' => 'Kotlin']
        );

        // Data awal Skill untuk Dashboard stat-card (Slide 42, 45, 46 & Slide 70)
        Skill::firstOrCreate(
            ['name' => 'Android Studio', 'category_id' => $mobileCat->id]
        );

        Skill::firstOrCreate(
            ['name' => 'Jetpack Compose', 'category_id' => $mobileCat->id]
        );

        Skill::firstOrCreate(
            ['name' => 'PHP & Laravel', 'category_id' => $webCat->id]
        );

        Skill::firstOrCreate(
            ['name' => 'Tailwind CSS', 'category_id' => $webCat->id]
        );

        Skill::firstOrCreate(
            ['name' => 'MySQL', 'category_id' => $dbCat->id]
        );

        Skill::firstOrCreate(
            ['name' => 'UI/UX Design', 'category_id' => $designCat->id]
        );

        Skill::firstOrCreate(
            ['name' => 'Figma', 'category_id' => $designCat->id]
        );
    }
}
