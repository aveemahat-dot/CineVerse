<?php
$isAdmin = true;

require_once '../includes/auth.php';
require_once '../includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: manage_movies.php");
    exit();
}

$id = (int)$_GET['id'];

// Get poster filename
$stmt = $pdo->prepare("SELECT poster FROM movies WHERE movie_id=?");
$stmt->execute([$id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if ($movie) {

    if (!empty($movie['poster'])) {

        $file = "../uploads/posters/" . $movie['poster'];

        if (file_exists($file)) {
            unlink($file);
        }

    }

    $delete = $pdo->prepare("DELETE FROM movies WHERE movie_id=?");
    $delete->execute([$id]);

}

header("Location: manage_movies.php?deleted=1");
exit();