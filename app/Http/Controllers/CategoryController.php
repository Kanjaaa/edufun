<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Menampilkan semua kategori (Data Science & Network Security)
        $categories = Category::all();

        return view('category.index', compact('categories'));
    }

    public function detail($id)
    {
        // Menampilkan course berdasarkan kategori
        $category = Category::findOrFail($id);
        $posts = Post::where('category_id', $id)->get();

        return view('category.detail', compact('category', 'posts'));
    }
    
}
