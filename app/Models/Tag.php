<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /**
     * Defines the many-to-many relationship between Tag and Article.
     *
     * A tag can belong to many articles, and an article can have many tags.
     * This method defines that relationship and allows you to access the articles
     * associated with a tag using $tag->articles.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function articles()
    {
        return $this->belongsToMany(Article::class);
    }
}
