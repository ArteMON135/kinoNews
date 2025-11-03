<?php

namespace App\Models;

use App\Models\Article_categories;
use App\Models\Article_tag;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'name',   
        'author', 
        'text',   
        'cover',
        'category_id'
    ];

    public function tags()
    {
        // Laravel будет искать промежуточную таблицу с именем 'article_article_tag'
        // Если ваша таблица называется по-другому (например, 'post_tag' или 'article_tags'),
        // нужно указать ее имя вторым аргументом.
        // Давайте предположим, что она называется 'article_tag'.
        return $this->belongsToMany(Article_tag::class, 'post_tag');
    }

    public function category()
    {
        return $this->belongsTo(Article_categories::class);
    }
}
