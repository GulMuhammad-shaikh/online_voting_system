<?php
include '../config/db.php';
include '../includes/header.php';
$res = $conn->query("SELECT * FROM candidates ORDER BY votes DESC");
?>
<h3>Voting Results</h3>
<table class="table table-bordered">
  <thead><tr><th>Candidate</th><th>Party</th><th>Votes</th></tr></thead>
  <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($r['name']); ?></td>
        <td><?php echo htmlspecialchars($r['party']); ?></td>
        <td><?php echo $r['votes']; ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>