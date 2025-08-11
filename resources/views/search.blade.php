@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Search</h1>

    <!-- Form for searching articles by ID -->
    <form id="searchArticleForm" method="GET" onsubmit="event.preventDefault(); searchById();">
        <input type="text" id="articleId" name="id" placeholder="Search by Article ID">
        <button type="submit">Search</button>
    </form>

    <!-- Form for searching articles by category slug -->
    <form id="searchCategoryForm" method="GET" onsubmit="event.preventDefault(); searchByCategory();">
        <input type="text" id="categorySlug" name="slug" placeholder="Search by Category">
        <button type="submit">Search</button>
    </form>

    <!-- Form for searching articles by tag slug -->
    <form id="searchTagForm" method="GET" onsubmit="event.preventDefault(); searchByTag();">
        <input type="text" id="tagSlug" name="slug" placeholder="Search by Tag">
        <button type="submit">Search</button>
    </form>
</div>

<script>
    function searchById() {
        const articleId = document.getElementById('articleId').value;
        if (articleId) {
            window.location.href = `/search/article/${articleId}`;
        }
    }

    function searchByCategory() {
        const categorySlug = document.getElementById('categorySlug').value;
        if (categorySlug) {
            window.location.href = `/search/category/${categorySlug}`;
        }
    }

    function searchByTag() {
        const tagSlug = document.getElementById('tagSlug').value;
        if (tagSlug) {
            window.location.href = `/search/tag/${tagSlug}`;
        }
    }
</script>
@endsection
