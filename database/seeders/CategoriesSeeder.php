<?php

namespace Database\Seeders;

use App\Models\Article_categories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article_categories::create(['name' => 'Новости']);
        Article_categories::create(['name' => 'Анонсы']);
        Article_categories::create(['name' => 'Биография']);
    }
}
