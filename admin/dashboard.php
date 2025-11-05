<?php
include '../config/db.php';
session_start();
if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
  header('Location: ../users/login.php');
  exit;
}
include '../includes/header.php';
$res = $conn->query("SELECT COUNT(*) AS cnt FROM candidates");
$r1 = $res->fetch_assoc();
$res2 = $conn->query("SELECT COUNT(*) AS cnt FROM users");
$r2 = $res2->fetch_assoc();
?>
<h3>Admin Dashboard</h3>
<div class="row">
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Total Candidates</h5>
        <p class="display-6"><?php echo $r1['cnt']; ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Registered Users</h5>
        <p class="display-6"><?php echo $r2['cnt']; ?></p>
      </div>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>