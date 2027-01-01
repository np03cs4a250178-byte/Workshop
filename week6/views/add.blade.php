@extends('layout')

@section('title', 'Add Story')

@section('content')

<h2>Add Story</h2>

@if ($errors)

    @foreach ($errors as $error)
        <p>{{ $error }}</p>
    @endforeach

@endif

<form method="post" action="add.php" enctype="multipart/form-data">

    <label for="Title">Title</label>

    <input
        type="text"
        id="Title"
        name="Title"
        value="{{ $title }}"
    >

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>

    <input
        type="file"
        id="file"
        name="file"
        accept="image/jpeg,image/png,image/webp"
    >

    <button type="submit">Add</button>

</form>

<a href="index.php">Back to Home</a>

@endsection