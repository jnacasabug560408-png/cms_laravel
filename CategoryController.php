<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Kunin lahat ng kategorya
    public function index()
    {
        return response()->json(Category::all(), 200);
    }

    // Mag-save ng bagong kategorya
    public function store(Request $request)
    {
        $request->validate([
            // Gamit ang 'category_name' gaya ng nasa Model mo
            'category_name' => 'required|string|unique:categories,category_name',
            'description' => 'nullable|string'
        ]);

        $category = Category::create([
            'category_name' => $request->category_name,
            'description' => $request->description
        ]);

        return response()->json([
            'message' => 'Category added successfully!',
            'data' => $category
        ], 201);
    }
}