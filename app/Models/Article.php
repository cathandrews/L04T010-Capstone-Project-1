<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Tag;

/**
 * Article Model
 *
 * This class represents an article in the database. It extends Laravel's Eloquent Model,
 * providing an easy way to interact with the Article table.
 */
class Article extends Model
{
    // Use the HasFactory trait to enable model factory functionality.
    use HasFactory;

    /**
     * Specify the table associated with the model.
     *
     * Laravel defaults to the plural form ("articles"), so we override it here.
     */
    protected $table = 'Article';

    /**
     * Defines the relationship between Article and Category.
     *
     * An article belongs to a single category. This method defines that relationship.
     * It allows you to access the category associated with an article using $article->category.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Define the many-to-many relationship between Article and Tag.
     *
     * An article can have multiple tags, and a tag can belong to multiple articles.
     * This method defines that many-to-many relationship.
     * It allows you to access the tags associated with an article using $article->tags.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
