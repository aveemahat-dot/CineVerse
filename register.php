<?php
require_once 'includes/config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (
        empty($full_name) ||
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $message = "Please fill in all fields.";

    } elseif ($password != $confirm_password) {

        $message = "Passwords do not match.";

    } else {

        $check = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
        $check->execute([$email, $username]);

        if ($check->rowCount() > 0) {

            $message = "Email or Username already exists.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = $pdo->prepare("
                INSERT INTO users
                (full_name, username, email, password)
                VALUES (?, ?, ?, ?)
            ");

            $sql->execute([
                $full_name,
                $username,
                $email,
                $hashedPassword
            ]);
header("Location: login.php?registered=success");
exit();
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">

<h2>Create Account</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">

<label>Full Name</label><br>
<input type="text" name="full_name"><br><br>

<label>Username</label><br>
<input type="text" name="username"><br><br>

<label>Email</label><br>
<input type="email" name="email"><br><br>

<label>Password</label><br>
<input type="password" name="password"><br><br>

<label>Confirm Password</label><br>
<input type="password" name="confirm_password"><br><br>

<button type="submit" class="btn">
Register
</button>

</form>

</div>

<?php
include 'includes/footer.php';
?>