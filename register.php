<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (full_name, email, password, role) 
            VALUES ('$full_name', '$email', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Account created! You can now log in.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: Email already exists or invalid input.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Survival - Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>School Survival</h2>
    <p class="subtitle">Create your account</p>
    <?php echo $message; ?>
    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Select Your Role</label>
        <select name="role" required>
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="canteen">Canteen Vendor</option>
            <option value="bookstore">Bookstore Seller</option>
        </select>

        <button type="submit" name="register">Register</button>
    </form>
    <p class="bottom-link"><a href="login.php">Already have an account? Login here</a></p>
</div>
</body>
</html>
