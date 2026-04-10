<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
</head>
<body>

<h1>Blog Posts</h1>

@extends('layout')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Blog Posts</h2>
    <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Create</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@foreach($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h4>{{ $post->title }}</h4>
            <p>{{ $post->body }}</p>

            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </div>
    </div>
@endforeach

@endsection

</body>
</html>