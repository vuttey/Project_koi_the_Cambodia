<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        // Load categories with their products
        $categories = Category::with('products')->get();

        return view('menu.index', compact('categories'));
    }
}
