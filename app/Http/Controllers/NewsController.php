<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\News;

class NewsController extends Controller
{
    public function show($slug)
    {
        $news = News::where('slug', $slug)
                    ->where('status', 'published')
                    ->with(['user', 'category', 'comments' => function($query) {
                        $query->where('is_approved', true)->latest();
                    }])
                    ->firstOrFail();
                    
        return view('news.show', compact('news'));
    }
}
