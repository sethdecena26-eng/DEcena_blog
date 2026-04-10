<!DOCTYPE html>
<html>
<head>
    <title>View Post</title>
</head>
<body>

@extends('layout')

@section('content')

<div class="card">
    <div class="card-body">
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->body }}</p>

        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Edit</a>

        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Delete</button>
        </form>
    </div>
</div>

@endsection

</body>
</html>