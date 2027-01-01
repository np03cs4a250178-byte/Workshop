@extends('layout')

@section('title', 'Delete Story')

@section('content')

<h2>Delete Story</h2>

@if ($error)
    <p class="error">{{ $error }}</p>
@endif

<p>
    Are you sure you want to delete
    <strong>{{ $record['Title'] }}</strong>?
</p>

<form method="post" action="delete.php?id={{ $record['StoryID'] }}">

    <button type="submit">Yes, delete</button>

    <a href="index.php">Cancel</a>

</form>

@endsection