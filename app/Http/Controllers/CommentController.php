<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Comment;
use App\Models\News;

class CommentController extends Controller
{
    public function store(Request $request, News $news)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string',
        ]);

        $news->comments()->create([
            'name' => $request->name,
            'email' => $request->email,
            'content' => $request->content,
            'is_approved' => true, // Auto-approve or false based on policy
        ]);

        return back()->with('success', 'Comment posted successfully.');
    }
}
