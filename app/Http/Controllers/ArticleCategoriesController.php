<?php

namespace App\Http\Controllers;

use App\Models\Article_categories;
use Illuminate\Http\Request;

class ArticleCategoriesController extends Controller
{
    public function index(Request $request)
    {
        return Article_categories::create($request->all());
    }
}
