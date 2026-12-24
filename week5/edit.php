<?php
require __DIR__ . '/connect.php';
require 'session_config.php';
$id = filter_var($_GET['StoryID'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT StoryID,Title FROM Stories WHERE StoryID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['Title'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Stories SET Title = :title WHERE StoryID = :id'
        );
        $stmt->execute(['title' => $title, 'id' => $id]);
        header('Location: index.php');
        exit;
    }
}
$maxSize = 2 * 1024 * 1024; // 2 MB
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

$imageFile = null;
$imagePath = null;
$mime = null;
$file = $_FILES['file'] ?? null;

if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxSize) {
        $errors[] = 'File is too large (maximum 2 MB).';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            $mime = null;
        }
    }
}
if (!$errors && $mime !== null) {
    $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $imagePath = __DIR__ . '/uploads/' . $imageFile;
    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
        $errors[] = 'The image could not be saved.';
        $imageFile = null;
        $imagePath = null;
    }
}

if (!$errors) {
    try {
    $stmt = $pdo->prepare(
    'UPDATE Stories
     SET Title = :title,
         Image = COALESCE(:image, Image)
     WHERE StoryID = :id'
);
$stmt->execute([
    'title' => $title,
    'image' => $imageFile, // NULL keeps the current image
    'id' => $id,
]);
if ($imageFile !== null && !empty($record['MainImage'])) {
    $oldPath = __DIR__ . '/uploads/'
        . basename($record['MainImage']);
    if (is_file($oldPath)) {
        unlink($oldPath);
    }
}


        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($imagePath !== null && is_file($imagePath)) {
            unlink($imagePath);
        }
        error_log($e->getMessage());
        $errors[] = 'The record could not be saved. Please try again.';
    }
}


