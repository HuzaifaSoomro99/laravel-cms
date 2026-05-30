<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();

        return view('pages.post', compact('posts'));
    }
    public function show($id)
    {
        $post = Post::findOrFail($id);

        $latestPosts = Post::latest()->take(3)->get();

        return view('pages.show', compact('post', 'latestPosts'));
    }
}
