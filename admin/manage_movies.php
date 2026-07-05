<?php
$isAdmin = true;

require_once '../includes/auth.php';
require_once '../includes/config.php';

$sql = $pdo->query("
    SELECT movies.*, genres.genre_name
    FROM movies
    INNER JOIN genres
    ON movies.genre_id = genres.genre_id
    ORDER BY movie_id DESC
");

$movies = $sql->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container">

<h1>Manage Movies</h1>

<table class="movie-table">

    <thead>

        <tr>
            <th>ID</th>
            <th>Poster</th>
            <th>Title</th>
            <th>Genre</th>
            <th>Director</th>
            <th>Year</th>
            <th>Actions</th>
        </tr>

    </thead>

    <tbody>

    <?php foreach($movies as $movie): ?>

    <tr>

        <td><?= $movie['movie_id']; ?></td>

        <td>

        <?php if(!empty($movie['poster'])): ?>

            <img src="../uploads/posters/<?= htmlspecialchars($movie['poster']); ?>" width="70">

        <?php else: ?>

            No Image

        <?php endif; ?>

        </td>

        <td><?= htmlspecialchars($movie['title']); ?></td>

        <td><?= htmlspecialchars($movie['genre_name']); ?></td>

        <td><?= htmlspecialchars($movie['director']); ?></td>

        <td><?= htmlspecialchars($movie['release_year']); ?></td>

        <td>

            <a class="btn" href="edit_movie.php?id=<?= $movie['movie_id']; ?>">Edit</a>

          <a href="delete_movie.php?id=<?= $movie['movie_id']; ?>"
   onclick="return confirm('Are you sure you want to delete this movie?');"
   class="btn btn-danger">
   Delete
</a>

        </td>

    </tr>

    <?php endforeach; ?>

    </tbody>

</table>

</div>

<?php include '../includes/footer.php'; ?>