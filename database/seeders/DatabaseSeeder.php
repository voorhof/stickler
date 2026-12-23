<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $seeders = [AdminUserAndRoleSeeder::class];

        if (config('stickler.options.enable_opening_hours')) {
            $seeders[] = BusinessHoursSeeder::class;
        }

        if (config('stickler.options.enable_contact_messages')) {
            $seeders[] = MessageSeeder::class;
        }

        if (config('stickler.options.enable_page_management')) {
            $seeders[] = PageSeeder::class;
        }

        if (config('stickler.options.enable_blog_management')) {
            $seeders[] = PostSeeder::class;
        }

        if (config('stickler.options.enable_shop_management')) {
            $seeders[] = ProductSeeder::class;
        }

        if (config('stickler.options.enable_project_management')) {
            $seeders[] = ProjectSeeder::class;
        }

        if (config('stickler.options.enable_shop_management')) {
            $seeders[] = OrderSeeder::class;
        }

        if (config('stickler.options.enable_shopping_cart')) {
            $seeders[] = CartSeeder::class;
        }

        $seeders[] = CategorySeeder::class;
        $seeders[] = TagSeeder::class;

        $this->call($seeders);
    }
}
