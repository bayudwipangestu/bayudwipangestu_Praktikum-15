<?php

namespace App\Http\Controllers;

use App\Models\Article;

class FrontendController extends Controller
{
    public function show($slug)
    {
        $article = Article::with([
            'category',
            'tags',
            'user.profile'
        ])
        ->where('slug', $slug)
        ->firstOrFail();

        return view('frontend.show', compact('article'));
    }
}