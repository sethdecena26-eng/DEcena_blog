<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>

@extends('layout')

@section('content')

<h2>Create Post</h2>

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

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Body</label>
        <textarea name="body" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Save</button>
</form>

@endsection

</body>
</html>