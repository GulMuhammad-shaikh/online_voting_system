<?php
session_start();
require_once "../db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,
        "SELECT * FROM voters WHERE email='$email' AND password='$password'"
    );

    if (mysqli_num_rows($result) == 1) {
        $voter = mysqli_fetch_assoc($result);
        $_SESSION['voter_id'] = $voter['id'];
        header("Location: vote.php");
    } else {
        echo "Invalid Login";
    }
}
?>
<link rel="stylesheet" href="../style.css">

<form method="POST">
    <h3>Voter Login</h3>
    <input type="email" name="email" required><br><br>
    <input type="password" name="password" required><br><br>
    <button name="login">Login</button>
</form>
