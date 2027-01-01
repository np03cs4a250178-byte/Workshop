<article class="story-card">

    @if(!empty($resource['Image']))
        <img
            src="{{ $resource['Image'] }}"
            alt="{{ $resource['ImageAlt'] ?? '' }}"
        >
    @endif

    <h3>{{ $resource['Title'] }}</h3>

    <p>{{ $resource['Description'] }}</p>

</article>