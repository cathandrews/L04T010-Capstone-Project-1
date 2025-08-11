<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Set the title of the page to include the category name -->
    <title>{{ $category->name }} - Articles</title>
</head>
<body>
    <!-- Display the category name in the heading -->
    <h1>Articles in {{ $category->name }}</h1>

    <!-- Check if there are any articles in the category -->
    @if($articles->isEmpty())
        <!-- Display a message if no articles are found -->
        <p>No articles found in this category.</p>
    @else
        <!-- List all articles in the category -->
        <ul>
            @foreach($articles as $article)
                <li>
                    <!-- Display article title as a link to the article page -->
                    <h2><a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a></h2>
                    <!-- Display article content -->
                    <p>{{ $article->content }}</p>
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
