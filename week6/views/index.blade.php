@extends('layout')

@section('title', 'Human Stories and Ideas')

@section('content')

<main>
    <h1>Human Stories and ideas</h1>
</main>

<section>
    A place to read all human stories.
</section>

<article>
    Lorem Ipsum is simply dummy text of the printing and typesetting
    industry. Lorem Ipsum has been the industry's standard text ever
    since 1966, when designers at Letraset and James Mosley, the
    librarian at St Bride Printing Library in London, took a 1914
    Cicero translation and scrambled it to make dummy text for Letraset's
    Body Type sheets. It has survived not only many decades, but also
    the leap into electronic typesetting, remaining essentially unchanged.
    It was popularised thanks to these sheets and more recently with
    desktop publishing software like Aldus PageMaker and Microsoft Word
    including versions of Lorem Ipsum.
</article>


<section class="stories">
    <h2>Featured Stories</h2>

    <div class="story-container">

        <section class="resource-grid">

            @if (!$rows)
                <p>No records found.</p>
            @endif

            @foreach ($rows as $row)

                <article class="card">

                    @if (!empty($row['Image']))
                        <img
                            src="{{ $row['Image'] }}"
                            alt="{{ $row['ImageAlt'] ?? '' }}"
                        >
                    @endif

                    <h3>{{ $row['Title'] }}</h3>

                    <p>{{ $row['Description'] ?? '' }}</p>

<a href="edit.php?StoryID={{ $row['StoryID'] }}">Edit</a>

                    <a href="delete.php?id={{ $row['StoryID'] }}">Delete</a>

                </article>

            @endforeach

        </section>

    </div>
</section>


<section class="stories">
    <h2>Beginner Reads</h2>

    <div class="story-container">

        @foreach ($beginnerStories as $story)

            <article class="story-card">

                <img
                    src="{{ $story['image'] }}"
                    alt="{{ $story['alt'] ?? '' }}"
                >

                <h3>{{ $story['title'] }}</h3>

                <p>{{ $story['description'] }}</p>

                <span>{{ $story['category']['Level'] }}</span>

            </article>

        @endforeach

    </div>
</section>


<section>

    @for ($i = 1; $i <= $totalPages; $i++)

        <a href="index.php?page={{ $i }}&q={{ urlencode($search) }}&filter={{ urlencode($filter) }}">
            {{ $i }}
        </a>

    @endfor

</section>


<section>
    <h2>Reading at a Glance</h2>

    @foreach ($storySummaries as $summary)

        <br>

        {{ $summary }}

    @endforeach

</section>


<form method="post" action="add.php" enctype="multipart/form-data">

    <label for="Title">Title</label>

    <input
        type="text"
        id="Title"
        name="Title"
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


<form method="get" action="index.php">

    <input
        type="search"
        name="q"
        placeholder="Search"
        value="{{ $search }}"
    >

    <select name="filter">

        <option value="">All</option>

        <option value="Beginner" {{ $filter == 'Beginner' ? 'selected' : '' }}>
            Beginner
        </option>

        <option value="Intermediate" {{ $filter == 'Intermediate' ? 'selected' : '' }}>
            Intermediate
        </option>

    </select>

    <button type="submit">Search</button>

    <a href="index.php">Reset</a>

</form>


<section>
    <h2>Reading Statistics</h2>

    <p>
        Total reading time:
        {{ formatDuration($totalWeeks) }}
    </p>
</section>


<aside>
    <h5>Did You Know?</h5>
    <p>Human body has 2 eyes</p>
</aside>


<figure>
    <img
        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFOwCFAFKo87bScHtqL6UN3ERU-7TsONh4JKiSV4F8mg&s=10"
        alt="Our website logo"
    >

    <figcaption>Our logo</figcaption>
</figure>

@endsection