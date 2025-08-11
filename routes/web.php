<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

// Load default authentication routes (login, registration, password reset, etc.)
Auth::routes();

// Route to display articles on the home page
Route::get('/', [ArticleController::class, 'index']);

// Route to display a specific article by its ID
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

// Route to display articles filtered by a specific category slug
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// Route to display articles filtered by a specific tag slug
Route::get('/tag/{slug}', [TagController::class, 'show'])->name('tags.show');

// Route to display the legal information page
Route::get('/legal', [LegalController::class, 'index'])->name('legal.index');

// Route to display the search page with search bars for articles, categories, and tags
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Route to handle search by article ID and redirect to the specific article page
Route::get('/search/article/{id}', [SearchController::class, 'searchByArticleId'])->name('search.article');

// Route to handle search by category slug and redirect to the specific category page
Route::get('/search/category/{slug}', [SearchController::class, 'searchByCategory'])->name('search.category');

// Route to handle search by tag slug and redirect to the specific tag page
Route::get('/search/tag/{slug}', [SearchController::class, 'searchByTag'])->name('search.tag');

// Group of routes protected by the 'admin' middleware
Route::middleware(['admin'])->group(function () {
    // Route to display the admin console
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    // Route to handle the creation of new article types
    Route::post('/admin/article-types', [AdminController::class, 'createArticleType'])->name('admin.article-types.store');

    // Route to handle the renaming of existing article types by ID
    Route::put('/admin/article-types/{id}', [AdminController::class, 'renameArticleType'])->name('admin.article-types.update');

    // Route to handle the deletion of articles by ID
    Route::delete('/admin/articles/{id}', [AdminController::class, 'deleteArticle'])->name('admin.articles.destroy');
});

// Protected routes that require authentication
Route::middleware(['auth'])->group(function () {
    // Route to display the user dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // User preferences routes
    Route::post('/user/preferences', [UserController::class, 'storePreferences'])->name('user.preferences.store');
    Route::get('/user/preferences', [UserController::class, 'getPreferences'])->name('user.preferences');
    Route::delete('/user/preferences', [UserController::class, 'clearPreferences'])->name('user.preferences.clear');
});
