<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show($id)
    {
        $post = Post::with(['writer', 'category'])->findOrFail($id);
        return view('post.detail', compact('post'));
    }
}
