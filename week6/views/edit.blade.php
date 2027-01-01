@extends('layout')

@section('title', 'Edit Story')

@section('content')

<h2>Edit Story</h2>

@if ($errors)

    @foreach ($errors as $error)
        <p>{{ $error }}</p>
    @endforeach

@endif

<form method="post" action="edit.php?StoryID={{ $record['StoryID'] }}" enctype="multipart/form-data">

    <label for="Title">Title</label>

    <input
        type="text"
        id="Title"
        name="Title"
        value="{{ $title }}"
    >

    <label>Current Image</label>

    @if (!empty($record['Image']))
        <img src="uploads/{{ basename($record['Image']) }}" alt="Current story image">
    @endif

    <label for="file">Change Image (JPG, PNG or WEBP, maximum 2 MB)</label>

    <input
        type="file"
        id="file"
        name="file"
        accept="image/jpeg,image/png,image/webp"
    >

    <button type="submit">Update</button>

</form>

<a href="index.php">Back to Home</a>

@endsection