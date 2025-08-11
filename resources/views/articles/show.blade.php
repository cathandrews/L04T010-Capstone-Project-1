<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - Cool Tech</title>
    <!-- Define the character encoding and viewport for responsive design -->
</head>
<body>
    <!-- Display the article title -->
    <h1>{{ $article->title }}</h1>

    <!-- Display the article content -->
    <p>{{ $article->content }}</p>

    <!-- Display the creation date of the article -->
    <p>Created at: {{ $article->created_at->format('Y-m-d H:i:s') }}</p>

    <!-- Display the category of the article with a link to the category page -->
    <p>Category: <a href="{{ route('categories.show', $article->category->slug) }}">{{ $article->category->name }}</a></p>

    <!-- Display the tags associated with the article -->
    <p>Tags:
        @foreach($article->tags as $tag)
            <!-- Display each tag with a link to the tag page -->
            <a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a>{{ !$loop->last ? ',' : '' }}
        @endforeach
    </p>
</body>
</html>

