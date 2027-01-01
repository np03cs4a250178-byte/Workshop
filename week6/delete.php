<?php

require 'session_config.php';
require __DIR__ . '/connect.php';
require 'blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT StoryID, Title, Image
     FROM Stories
     WHERE StoryID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            'DELETE FROM Stories WHERE StoryID = :id'
        );

        $del->execute(['id' => $id]);

        // Delete image after successful database deletion
        if (!empty($record['Image'])) {

            $path = __DIR__ . '/uploads/'
                . basename($record['Image']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This record could not be deleted.';
    }
}

$blade->run('delete', [
    'record' => $record,
    'error' => $error
]);

?>