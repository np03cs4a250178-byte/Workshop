<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Human Stories and Ideas</title>
</head>
<body>

<nav>
    <a href="#">Home</a>
    <a href="about-us.html">About us</a>
</nav>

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

<?php

require 'functions.php';
$stories = [
    [
        "title" => "The Power of Human Stories",
        "description" => "Stories help us understand people's experiences, emotions, and different perspectives.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_torrFwBBHNGBOEWDfC9umEJ7n_LXfj5U5CuL1AIT2g&s=10",
        "alt" => "A peaceful landscape surrounded by mountains",
        "category" => "Human Stories"
    ],
    [
        "title" => "Ideas That Change the World",
        "description" => "Explore ideas that inspire creativity, innovation, and positive change in society.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTql5M5Wqmgu3cn2Uyqfa7LYLfGxb_C9eH1skPvdVaQzA&s=10",
        "alt" => "Technology and digital innovation",
        "category" => "Ideas"
    ],
    [
        "title" => "Discover New Perspectives",
        "description" => "Learn how different viewpoints can help us grow and understand the world better.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTvlnUR7rjGjlID3Q6OZ6HG3AJEzE-Rdn_ylwZRlL9WuA&s",
        "alt" => "People working together in an office",
        "category" => "Inspiration"
    ]
];

$featuredStories = [
    [
        "title" => "Theory of Everything",
        "description" => "The Theory of Everything by Stephen Hawking explores the origin, structure, history, and future of the universe through a collection of lectures.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcScJy_sQ5yKSSf0QAIvhclM9LY1O_TvJj-T2RDZDDst1g&s=10",
        "alt" => "Universe and space",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Einstein: His Life and Universe",
        "description" => "A biography by Walter Isaacson that explores Einstein's personal life, personality, scientific discoveries, and influence on the world.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQp3I7cfRHjr4DvBu8GZt2e3RyszxkOvF3w49XiSYruiQ&s",
        "alt" => "Science and technology",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],
    [
        "title" => "Moonwalk",
        "description" => "Michael Jackson's autobiography describing his childhood, music career, personal experiences, and the story behind his famous moonwalk dance.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSE7WAdziAwu1_X2cFzxa2eldkP8ERpmxzOJSSU_gvMwQ&s=10",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ]
];





$beginnerStories = getCoursesByLevel($featuredStories, "Beginner");


$storySummaries = getCourseSummaries($featuredStories);



$totalWeeks = getTotalWeeks($featuredStories);

?>



<section class="stories">
    <h2>Featured Stories</h2>

    <div class="story-container">

        <?php foreach ($stories as $story): ?>

            <article class="story-card">

                <img
                    src="<?= htmlspecialchars($story["image"]) ?>"
                    alt="<?= htmlspecialchars($story["alt"]) ?>"
                >

                <h3><?= htmlspecialchars($story["title"]) ?></h3>

                <p><?= htmlspecialchars($story["description"]) ?></p>

                <span><?= htmlspecialchars($story["category"]) ?></span>

            </article>

        <?php endforeach; ?>

    </div>
</section>


<section class="stories">
    <h2>Beginner Reads</h2>

    <div class="story-container">

        <?php foreach ($beginnerStories as $story): ?>

            <article class="story-card">

                <img
                    src="<?= htmlspecialchars($story["image"]) ?>"
                    alt="<?= htmlspecialchars($story["alt"]) ?>"
                >

                <h3><?= htmlspecialchars($story["title"]) ?></h3>

                <p><?= htmlspecialchars($story["description"]) ?></p>

                <span><?= htmlspecialchars($story["category"]["Level"]) ?></span>

            </article>

        <?php endforeach; ?>

    </div>
</section>


<section>
    <h2>Reading at a Glance</h2>



        <?php foreach ($storySummaries as $summary): ?>

          <br> <?= htmlspecialchars($summary) ?>

        <?php endforeach; ?>


</section>



<section>
    <h2>Reading Statistics</h2>

    <p>
        Total reading time:
        <?= formatDuration($totalWeeks) ?>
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


<footer>
    Copyright John 2025-2026
</footer>

</body>
</html>
```