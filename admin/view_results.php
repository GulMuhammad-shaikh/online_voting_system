<?php
require_once "../db.php";
$result = mysqli_query($conn, "SELECT * FROM candidates");
?>
<link rel="stylesheet" href="../style.css">

<h3>Voting Results</h3>

<table border="1">
<tr>
    <th>Candidate</th>
    <th>Votes</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['votes']; ?></td>
</tr>
<?php } ?>
</table>
