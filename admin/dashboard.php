<?php

$isAdmin = true;
require_once '../includes/auth.php';
require_once '../includes/config.php';

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container">

<h1>🎬 Admin Dashboard</h1>

<p>Welcome,
<strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>

</p>

<hr><br>


<a class="btn" href="add_movie.php">➕ Add Movie</a>

<a class="btn" href="manage_movies.php">
🎞 Manage Movies
</a>


<a class="btn" href="../logout.php">Logout</a>

</div>

<?php
include '../includes/footer.php';
?>
