<?php
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: movies.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
SELECT movies.*, genres.genre_name
FROM movies
INNER JOIN genres
ON movies.genre_id=genres.genre_id
WHERE movie_id=?
");

$stmt->execute([$id]);

$movie=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$movie){
    die("Movie not found.");
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">

<h1><?= htmlspecialchars($movie['title']); ?></h1>

<?php if(!empty($movie['poster'])): ?>

<img
src="uploads/posters/<?= htmlspecialchars($movie['poster']); ?>"
style="width:300px;border-radius:10px;">

<?php endif; ?>

<p><strong>Genre:</strong> <?= htmlspecialchars($movie['genre_name']); ?></p>

<p><strong>Director:</strong> <?= htmlspecialchars($movie['director']); ?></p>

<p><strong>Release Year:</strong> <?= htmlspecialchars($movie['release_year']); ?></p>

<p><strong>Duration:</strong> <?= htmlspecialchars($movie['duration']); ?> minutes</p>

<p><strong>Language:</strong> <?= htmlspecialchars($movie['language']); ?></p>

<p>
<strong>Description:</strong><br><br>
<?= nl2br(htmlspecialchars($movie['description'])); ?>
</p>

<?php if(!empty($movie['trailer_link'])): ?>

<p>

<a
href="<?= htmlspecialchars($movie['trailer_link']); ?>"
target="_blank"
class="btn">

Watch Trailer

</a>

</p>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>