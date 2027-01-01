<?php

require 'session_config.php';
require __DIR__ . '/connect.php';
require 'functions.php';
require 'blade.php';

// Hardcoded stories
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


// Search, filter and pagination
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'rl.LevelName = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = '
    FROM Stories m
    LEFT JOIN ReadingLevels rl
    ON m.LevelID = rl.LevelID
';

// Count records
$count = $pdo->prepare(
    'SELECT COUNT(*) ' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;


// Fetch stories
$sql = '
    SELECT m.StoryID, m.Title, m.Description, m.Image, m.ImageAlt
    ' . $fromSql . $whereSql . '
    ORDER BY m.StoryID DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();


echo $blade->run('index', [
    'rows' => $rows,
    'search' => $search,
    'filter' => $filter,
    'totalPages' => $totalPages,
    'beginnerStories' => $beginnerStories,
    'storySummaries' => $storySummaries,
    'totalWeeks' => $totalWeeks
]);