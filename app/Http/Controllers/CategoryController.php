<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/**
 * CategoryController
 *
 * This controller handles the logic for displaying articles by category.
 */
class CategoryController extends Controller
{
    /**
     * Display articles of a specific category.
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        // Fetch the category by its slug or fail with a 404 error if not found
        $category = Category::where('slug', $slug)->firstOrFail();
        // Fetch articles belonging to this category
        $articles = $category->articles()->orderBy('created_at', 'desc')->get();
        // Pass the category and its articles to the view
        return view('categories.show', compact('category', 'articles'));
    }
}
