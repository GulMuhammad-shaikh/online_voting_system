<?php
include '../config/db.php';
session_start();
if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
  header('Location: ../users/login.php');
  exit;
}
include '../includes/header.php';
$res = $conn->query("SELECT * FROM candidates ORDER BY votes DESC");
?>
<h3>Candidates</h3>
<a class="btn btn-success mb-3" href="add_candidate.php">Add Candidate</a>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Party</th><th>Votes</th></tr></thead>
  <tbody>
  <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo htmlspecialchars($row['name']); ?></td>
      <td><?php echo htmlspecialchars($row['party']); ?></td>
      <td><?php echo $row['votes']; ?></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>