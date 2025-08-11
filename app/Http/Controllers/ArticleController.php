<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

/**
 * ArticleController
 *
 * This controller handles the logic for displaying articles.
 * It interacts with the Article model to fetch data and passes it to the views.
 */
class ArticleController extends Controller
{
    /**
     * Display a listing of the latest articles.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch the latest 5 articles from the database, ordered by the 'created_at' field in descending order
        $articles = Article::orderBy('created_at', 'desc')->take(5)->get();
        // Pass the fetched articles to the 'home' view
        return view('home', compact('articles'));
    }

    /**
     * Display the specified article.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Fetch the article by its ID or fail with a 404 error if not found
        $article = Article::findOrFail($id);
        // Pass the fetched article to the 'articles.show' view
        return view('articles.show', compact('article'));
    }
}
