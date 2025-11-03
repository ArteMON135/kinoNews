<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article::create([
            'name' => 'Новост №1',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №2',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!!',
        ]);
        Article::create([
            'name' => 'Новост №3',
            'author' => 'Admin',
            'text' => 'В российский прокат вышло трогательное семейное фэнтези  «Ужастики. Ожившие рисунки», ',
        ]);
        Article::create([
            'name' => 'Новост №4',
            'author' => 'Admin',
            'text' => 'Рассказываем о новинках и спецпоказах, которые можно увидеть в российских кинотеатрах на этой неделе.',
        ]);
        Article::create([
            'name' => '«Хроники русской революции»: царь-сериал Андрея Кончаловского',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №6',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №7',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №8',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №9',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №10',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №11',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
        Article::create([
            'name' => 'Новост №12',
            'author' => 'Admin',
            'text' => 'Новость не доступна вам!',
        ]);
    }
}
