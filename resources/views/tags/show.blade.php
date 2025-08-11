<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Set the title of the page to include the tag name -->
    <title>{{ $tag->name }} - Articles</title>
</head>
<body>
    <!-- Display the tag name in the heading -->
    <h1>Articles tagged with {{ $tag->name }}</h1>

    <!-- Check if there are any articles with the tag -->
    @if($articles->isEmpty())
        <!-- Display a message if no articles are found -->
        <p>No articles found with this tag.</p>
    @else
        <!-- List all articles with the tag -->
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
