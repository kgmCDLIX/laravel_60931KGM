<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() // отдает все категории в categories.index
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    public function show($id) // находит одну категорию, возвращает в categories.show
    {
        $category = Category::findOrFail($id);
        $listings = $category->listings;

        return view('categories.show', compact('category','listings'));
    }
}
