<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // ambil 3 postingan terbaru
        $posts = Post::latest()->take(5)->get();
        return view('home', compact('posts'));
    }
}
