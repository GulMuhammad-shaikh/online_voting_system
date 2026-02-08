<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../db.php"; // 🔥 BULLETPROOF PATH

if (!isset($conn)) {
    die("DB connection not loaded");
}

if (isset($_POST['register'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "INSERT INTO voters (name, email, password)
            VALUES ('$name', '$email', '$password')";

    if (!mysqli_query($conn, $sql)) {
        die("Insert Error: " . mysqli_error($conn));
    }

    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Voter Registration</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h3>Voter Registration</h3>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <a href="login.php">Already registered? Login</a>
</div>

</body>
</html>
