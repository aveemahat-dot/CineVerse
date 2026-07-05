<?php

require_once 'includes/config.php';

$stmt = $pdo->query("
    SELECT movies.*, genres.genre_name
    FROM movies
    JOIN genres ON movies.genre_id = genres.genre_id
    ORDER BY movie_id DESC
    LIMIT 6
");

$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="hero">

    <h1>Discover Your Next Favorite Movie</h1>

    <p>
        Read reviews, rate movies, and explore the world of cinema with CineVerse.
    </p>

    <a href="movies.php" class="btn">Browse Movies</a>

</section>

<div class="container">

    <h2>Latest Movies</h2>

    <div class="movie-grid">

        <?php foreach($movies as $movie): ?>

            <div class="movie-card">

                <?php if(!empty($movie['poster'])): ?>

                    <img
                        src="uploads/posters/<?= htmlspecialchars($movie['poster']); ?>"
                        alt="<?= htmlspecialchars($movie['title']); ?>">

                <?php endif; ?>

                <h3><?= htmlspecialchars($movie['title']); ?></h3>

                <p>
                    <strong>Genre:</strong>
                    <?= htmlspecialchars($movie['genre_name']); ?>
                </p>

                <p>
                    <strong>Year:</strong>
                    <?= htmlspecialchars($movie['release_year']); ?>
                </p>

                <a
                    href="movie.php?id=<?= $movie['movie_id']; ?>"
                    class="btn">

                    View Details

                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>