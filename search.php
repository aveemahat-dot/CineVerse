<?php
require_once 'includes/config.php';

$search = "";

if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

$stmt = $pdo->prepare("
SELECT movies.*, genres.genre_name
FROM movies
INNER JOIN genres
ON movies.genre_id = genres.genre_id
WHERE title LIKE ?
ORDER BY movie_id DESC
");

$stmt->execute(["%$search%"]);

$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">

<h1>Search Movies</h1>

<form method="GET">

<input
type="text"
name="search"
placeholder="Search movie..."
value="<?= htmlspecialchars($search); ?>">

<button class="btn">
Search
</button>

</form>

<br>

<div class="movie-grid">

<?php if(count($movies)>0): ?>

<?php foreach($movies as $movie): ?>

<div class="movie-card">

<?php if(!empty($movie['poster'])): ?>

<img
src="uploads/posters/<?= htmlspecialchars($movie['poster']); ?>">

<?php endif; ?>

<h3><?= htmlspecialchars($movie['title']); ?></h3>

<p><?= htmlspecialchars($movie['genre_name']); ?></p>

<a
href="movie.php?id=<?= $movie['movie_id']; ?>"
class="btn">

View Details

</a>

</div>

<?php endforeach; ?>

<?php else: ?>

<p>No movies found.</p>

<?php endif; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>