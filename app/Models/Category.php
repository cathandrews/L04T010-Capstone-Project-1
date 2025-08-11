<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * Defines the relationship between Category and Article.
     *
     * A category can have many articles. This method defines that one-to-many relationship.
     * It allows you to access the articles associated with a category using $category->articles.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
