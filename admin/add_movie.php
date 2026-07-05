<?php
$isAdmin = true;
require_once '../includes/auth.php';
require_once '../includes/config.php';

$message = "";

// Get all genres
$genres = $pdo->query("SELECT * FROM genres ORDER BY genre_name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $genre = $_POST['genre'];
    $director = trim($_POST['director']);
    $release_year = $_POST['release_year'];
    $duration = $_POST['duration'];
    $language = trim($_POST['language']);
    $trailer = trim($_POST['trailer']);
    $description = trim($_POST['description']);

    $poster = "";

    if(isset($_FILES['poster']) && $_FILES['poster']['error']==0){

        $poster = time() . "_" . basename($_FILES['poster']['name']);

        move_uploaded_file(
            $_FILES['poster']['tmp_name'],
            "../uploads/posters/" . $poster
        );
    }

    $sql = $pdo->prepare("INSERT INTO movies
    (genre_id,title,director,release_year,duration,language,poster,trailer_link,description)
    VALUES(?,?,?,?,?,?,?,?,?)");

    $sql->execute([
        $genre,
        $title,
        $director,
        $release_year,
        $duration,
        $language,
        $poster,
        $trailer,
        $description
    ]);

    $message = "Movie added successfully!";
}

include '../includes/header.php';
?>

<div class="container">

<h1>Add Movie</h1>

<?php
if($message!=""){
    echo "<p style='color:lime;'>$message</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

<label>Movie Title</label>
<input type="text" name="title" required>

<br><br>

<label>Genre</label>

<select name="genre" required>

<?php
foreach($genres as $genre){
?>

<option value="<?= $genre['genre_id']; ?>">
<?= htmlspecialchars($genre['genre_name']); ?>
</option>

<?php } ?>

</select>

<br><br>

<label>Director</label>
<input type="text" name="director">

<br><br>

<label>Release Year</label>
<input type="number" name="release_year">

<br><br>

<label>Duration (Minutes)</label>
<input type="number" name="duration">

<br><br>

<label>Language</label>
<input type="text" name="language">

<br><br>

<label>Trailer Link</label>
<input type="url" name="trailer">

<br><br>

<label>Description</label>

<textarea
name="description"
rows="6"
style="width:100%;"></textarea>

<br><br>

<label>Poster</label>

<input type="file"
name="poster"
accept="image/*">

<br><br>

<button class="btn">
Save Movie
</button>

</form>

</div>

<?php
include '../includes/footer.php';
?>