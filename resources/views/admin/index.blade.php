@extends('layouts.app')

{{-- This section defines the content that will be inserted into the layout --}}
@section('content')
<div class="container">
    <h1>Admin Console</h1>

    <!-- Form to create a new article type -->
    <form action="{{ route('admin.article-types') }}" method="POST">
        @csrf <!-- CSRF token for security -->
        <input type="text" name="name" placeholder="New Article Type" required>
        <button type="submit">Create Article Type</button>
    </form>

    <!-- Form to rename an article type -->
    <form action="{{ url('/admin/article-types/1') }}" method="POST">
        @csrf <!-- CSRF token for security -->
        @method('PUT') <!-- Spoofing PUT method since HTML forms only support GET and POST -->
        <input type="text" name="name" placeholder="Rename Article Type" required>
        <button type="submit">Rename Article Type</button>
    </form>

    <!-- Form to delete an article -->
    <form action="{{ url('/admin/articles/1') }}" method="POST">
        @csrf <!-- CSRF token for security -->
        @method('DELETE') <!-- Spoofing DELETE method since HTML forms only support GET and POST -->
        <button type="submit">Delete Article</button>
    </form>
</div>
@endsection
