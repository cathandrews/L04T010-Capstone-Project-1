<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\ArticleType;

/**
 * AdminController
 *
 * This controller handles administrative tasks such as managing article types.
 */
class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('admin.index');
    }

    /**
     * Create a new article type.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createArticleType(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        ArticleType::create($request->only('name'));
        return back()->with('success', 'Article type created successfully.');
    }

    /**
     * Rename an existing article type.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function renameArticleType(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $articleType = ArticleType::findOrFail($id);
        $articleType->update($request->only('name'));
        return back()->with('success', 'Article type renamed successfully.');
    }

    /**
     * Delete an article.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteArticle($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        return back()->with('success', 'Article deleted successfully.');
    }
}
