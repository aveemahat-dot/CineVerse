<?php
session_start();
require_once 'includes/config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please fill in all fields.";

    } else {

        $sql = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $sql->execute([$email]);

        if ($sql->rowCount() == 1) {

            $user = $sql->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];

                header("Location: index.php");
                exit();

            } else {

                $message = "Invalid password.";

            }

        } else {

            $message = "Account not found.";

        }

    }

}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">

    <h2>User Login</h2>

    <?php if(!empty($message)): ?>
        <p style="color:red;">
            <?= htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button class="btn">Login</button>

    </form>

    <br>

    <p>
        Are you an administrator?
        <a href="admin_login.php">Admin Login</a>
    </p>

</div>

<?php include 'includes/footer.php'; ?>