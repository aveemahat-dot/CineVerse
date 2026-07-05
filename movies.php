<?php
require_once 'includes/config.php';

$stmt = $pdo->query("
    SELECT movies.*, genres.genre_name
    FROM movies
    INNER JOIN genres
    ON movies.genre_id = genres.genre_id
    ORDER BY movies.movie_id DESC
");

$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">

    <h1>All Movies</h1>

    <?php if(count($movies) > 0): ?>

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
                        <strong>Director:</strong>
                        <?= htmlspecialchars($movie['director']); ?>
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

    <?php else: ?>

        <p>No movies found.</p>

    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>