<?php

namespace App\Models;

use App\Models\Article;
use Illuminate\Database\Eloquent\Model;

class Article_tag extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];
    public $timestamps = false;

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'post_tag');
    }

    public function posts()
    {
        return $this->belongsToMany(Article::class);
    }
}
