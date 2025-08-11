<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

/**
 * TagController
 *
 * This controller handles the logic for displaying articles by tag.
 */
class TagController extends Controller
{
    /**
     * Display articles of a specific tag.
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        // Fetch the tag by its slug or fail with a 404 error if not found
        $tag = Tag::where('slug', $slug)->firstOrFail();
        // Fetch articles belonging to this tag
        $articles = $tag->articles()->orderBy('created_at', 'desc')->get();
        // Pass the tag and its articles to the view
        return view('tags.show', compact('tag', 'articles'));
    }
}


