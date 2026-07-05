<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$isAdmin = true;

require_once '../includes/auth.php';
require_once '../includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: manage_movies.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM movies WHERE movie_id=?");
$stmt->execute([$id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    die("Movie not found.");
}

$genres = $pdo->query("SELECT * FROM genres ORDER BY genre_name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $genre = $_POST['genre'];
    $director = trim($_POST['director']);
    $release_year = $_POST['release_year'];
    $duration = $_POST['duration'];
    $language = trim($_POST['language']);
    $trailer = trim($_POST['trailer']);
    $description = trim($_POST['description']);

    $poster = $movie['poster'];

    if (
        isset($_FILES['poster']) &&
        $_FILES['poster']['error'] == 0
    ) {

        $extension = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($extension,$allowed)) {

            $poster = time().'_'.basename($_FILES['poster']['name']);

            move_uploaded_file(
                $_FILES['poster']['tmp_name'],
                "../uploads/posters/".$poster
            );

            if (
                !empty($movie['poster']) &&
                file_exists("../uploads/posters/".$movie['poster'])
            ) {
                unlink("../uploads/posters/".$movie['poster']);
            }

        }

    }

    $update = $pdo->prepare("
        UPDATE movies SET
        genre_id=?,
        title=?,
        director=?,
        release_year=?,
        duration=?,
        language=?,
        poster=?,
        trailer_link=?,
        description=?
        WHERE movie_id=?
    ");

    $update->execute([
        $genre,
        $title,
        $director,
        $release_year,
        $duration,
        $language,
        $poster,
        $trailer,
        $description,
        $id
    ]);

    header("Location: manage_movies.php?updated=1");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="container">

    <div class="form-container">

        <h1>Edit Movie</h1>

        <form method="POST" enctype="multipart/form-data">

            <label>Movie Title</label>
            <input type="text" name="title"
                value="<?= htmlspecialchars($movie['title']) ?>" required>

            <label>Genre</label>
            <select name="genre" required>

                <?php foreach($genres as $genre): ?>

                    <option
                        value="<?= $genre['genre_id']; ?>"
                        <?= ($genre['genre_id']==$movie['genre_id']) ? 'selected' : ''; ?>>

                        <?= htmlspecialchars($genre['genre_name']); ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Director</label>
            <input type="text" name="director"
                value="<?= htmlspecialchars($movie['director']) ?>">

            <label>Release Year</label>
            <input type="number" name="release_year"
                value="<?= htmlspecialchars($movie['release_year']) ?>">

            <label>Duration (minutes)</label>
            <input type="number" name="duration"
                value="<?= htmlspecialchars($movie['duration']) ?>">

            <label>Language</label>
            <input type="text" name="language"
                value="<?= htmlspecialchars($movie['language']) ?>">

            <label>Trailer Link</label>
            <input type="url" name="trailer"
                value="<?= htmlspecialchars($movie['trailer_link']) ?>">

            <label>Description</label>
            <textarea name="description" rows="6"><?= htmlspecialchars($movie['description']) ?></textarea>

            <label>Current Poster</label>
            <br><br>

            <?php if(!empty($movie['poster'])): ?>

                <img
                    src="../uploads/posters/<?= htmlspecialchars($movie['poster']) ?>"
                    style="width:180px;border-radius:10px;">

            <?php endif; ?>

            <br><br>

            <label>Upload New Poster (Optional)</label>
            <input type="file" name="poster">

            <br><br>

            <button type="submit" class="btn">
                Update Movie
            </button>

        </form>

    </div>

</div>

<?php
include '../includes/footer.php';
?>