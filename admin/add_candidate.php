<?php
require_once "../db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    mysqli_query($conn, "INSERT INTO candidates (name) VALUES ('$name')");
}
?>
<link rel="stylesheet" href="../style.css">

<form method="POST">
    <h3>Add Candidate</h3>
    <input type="text" name="name" required>
    <button name="add">Add</button>
</form>
