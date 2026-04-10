<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

@extends('layout')

@section('content')

<h2>Edit Post</h2>

<a href="{{ route('posts.index') }}" class="btn btn-secondary mb-3">Back</a>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $post->title }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Body</label>
        <textarea name="body" class="form-control">{{ $post->body }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection

</body>
</html>