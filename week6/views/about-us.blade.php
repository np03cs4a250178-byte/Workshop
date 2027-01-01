@extends('layout')

@section('title', 'About Us')

@section('content')

<main>
    We share human stories and ideas.
</main>

<section>
    <article>
        This is a place to share your creative stories and ideas to right audiance.
    </article>
</section>

<section>

    <p>Here is a demonstration of our product</p>

    <video width="640" height="360" controls>
        <source src="video.webm" type="video/webm">
        <source src="video.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <p>Here is a demonstration of our work</p>

    <audio controls>
        <source src="audio-file.mp3" type="audio/mpeg">
        <source src="audio-file.ogg" type="audio/ogg">
        Your browser does not support the audio element.
    </audio>

</section>

@endsection