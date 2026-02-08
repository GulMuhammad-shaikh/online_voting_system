<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION['voter_id'])) {
    header("Location: login.php");
}

$voter_id = $_SESSION['voter_id'];
$voter = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM voters WHERE id=$voter_id"));

if ($voter['has_voted'] == 1) {
    die("You have already voted.");
}

$candidates = mysqli_query($conn, "SELECT * FROM candidates");

if (isset($_POST['vote'])) {
    $candidate_id = $_POST['candidate'];

    mysqli_query($conn,
        "UPDATE candidates SET votes = votes + 1 WHERE id=$candidate_id");

    mysqli_query($conn,
        "UPDATE voters SET has_voted = 1 WHERE id=$voter_id");

    echo "Vote submitted successfully!";
}
?>
<link rel="stylesheet" href="../style.css">

<h3>Vote for Candidate</h3>

<form method="POST">
<?php while ($row = mysqli_fetch_assoc($candidates)) { ?>
    <input type="radio" name="candidate" value="<?php echo $row['id']; ?>" required>
    <?php echo $row['name']; ?><br>
<?php } ?>
<br>
<button name="vote">Submit Vote</button>
</form>
