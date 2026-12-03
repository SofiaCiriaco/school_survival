<?php
session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role'] = $row['role'];

            // Redirect based on role
            if ($row['role'] == 'student') {
                header("Location: student_dashboard.php");
            } elseif ($row['role'] == 'teacher') {
                header("Location: teacher_dashboard.php");
            } elseif ($row['role'] == 'canteen') {
                header("Location: canteen_dashboard.php");
            } elseif ($row['role'] == 'bookstore') {
                header("Location: bookstore_dashboard.php");
            }
            exit();
        } else {
            $error = "<p style='color:red;'>Incorrect password.</p>";
        }
    } else {
        $error = "<p style='color:red;'>No account found with that email.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Survival - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>School Survival</h2>
    <p class="subtitle">Sign in to your dashboard</p>
    <?php echo $error; ?>
    <form method="POST" action="">
        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>
    <p class="bottom-link"><a href="register.php">Don't have an account? Register here</a></p>
</div>
</body>
</html>
