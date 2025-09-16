<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Display category page
    public function index($id = null)
    {
        // All categories for the sidebar
        $categories = Category::all();

        // Products filtered by category if $id provided
        $products = $id
            ? Product::with('prices')->where('category_id', $id)->get()
            : Product::with('prices')->get();

        // Pass the selected category id to highlight active
        return view('category.index', compact('categories', 'products', 'id'));
    }

    // Optional API methods for JSON
    public function apiIndex()
    {
        $categories = Category::with('products')->get();
        return response()->json($categories);
    }

    public function apiShow($id)
    {
        $category = Category::with('products')->findOrFail($id);
        return response()->json($category);
    }

    // Store, update, destroy (for API or admin)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255|unique:category'
        ]);

        $category = Category::create($validated);
        return response()->json($category, 201);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'category_name' => 'sometimes|required|string|max:255|unique:category,category_name,' . $id . ',category_id'
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json(null, 204);
    }
}
