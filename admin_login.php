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

                if ($user['role'] != 'admin') {
                    $message = "Access denied. Admin only.";
                } else {

                    $_SESSION['admin_id'] = $user['user_id'];
                    $_SESSION['admin_name'] = $user['full_name'];
                    $_SESSION['admin_role'] = $user['role'];

                    header("Location: admin/dashboard.php");
                    exit();
                }

            } else {

                $message = "Invalid password.";
            }

        } else {

            $message = "Admin account not found.";
        }

    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">

<h2>Admin Login</h2>

<p style="color:red;"><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

<label>Email</label><br>
<input type="email" name="email" required><br><br>

<label>Password</label><br>
<input type="password" name="password" required><br><br>

<button class="btn">Login</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>