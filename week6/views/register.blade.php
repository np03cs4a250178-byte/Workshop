@extends('layout')

@section('title', 'Register')

@section('content')

<h2>Register</h2>

@if ($error)
    <p>{{ $error }}</p>
@endif

<form method="post" action="register.php">

    <input
        type="text"
        name="username"
        placeholder="Username"
        required
    >

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <button type="submit">Register</button>

</form>

@endsection