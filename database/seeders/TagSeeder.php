<?php

namespace Database\Seeders;

use App\Models\Article_tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article_tag::create(['name' => 'Октябрь']);
        Article_tag::create(['name' => 'Новости 2025']);
        Article_tag::create(['name' => 'Сентябрь']);
        Article_tag::create(['name' => 'Праздник']);
        Article_tag::create(['name' => 'Россия']);
    }
}
