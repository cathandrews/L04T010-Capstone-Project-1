<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;

/**
 * SearchController
 *
 * This controller handles search-related logic and redirects to appropriate views.
 */
class SearchController extends Controller
{
    /**
     * Display the search page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('search');
    }

    /**
     * Search by article ID and redirect to the article page.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function searchByArticleId($id)
    {
        $article = Article::findOrFail($id);
        return redirect()->route('articles.show', ['id' => $article->id]);
    }

    /**
     * Search by category slug and redirect to the category page.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\RedirectResponse
     */
    public function searchByCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        return redirect()->route('categories.show', ['slug' => $category->slug]);
    }

    /**
     * Search by tag slug and redirect to the tag page.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\RedirectResponse
     */
    public function searchByTag($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        return redirect()->route('tags.show', ['slug' => $tag->slug]);
    }
}
