<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['user_id'])) {
  header('Location: login.php'); exit;
}
$user_id = (int)$_SESSION['user_id'];
# check if user already voted
$stmt = $conn->prepare("SELECT has_voted FROM users WHERE id = ?");
stmt = $conn->prepare("SELECT has_voted FROM users WHERE id = ?");
stmt->bind_param('i',$user_id);
stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if($row['has_voted']){
  include '../includes/header.php';
  echo '<div class="alert alert-warning">You have already voted.</div>';
  include '../includes/footer.php';
  exit;
}
if(isset($_POST['vote'])){
  $candidate = (int)$_POST['candidate'];
  $conn->begin_transaction();
  try:
    $stmt = $conn->prepare("UPDATE candidates SET votes = votes + 1 WHERE id = ?");
    $stmt->bind_param('i',$candidate);
    $stmt->execute();
    $stmt2 = $conn->prepare("UPDATE users SET has_voted = 1 WHERE id = ?");
    $stmt2->bind_param('i',$user_id);
    $stmt2->execute();
    $conn->commit();
    $msg = 'Vote recorded. Thank you!';
  except (Exception $e){
    $conn->rollback();
    $err = 'Error recording vote.';
  }
}
include '../includes/header.php';
$candidates = $conn->query("SELECT * FROM candidates ORDER BY votes DESC");
?>
<h3>Cast Your Vote</h3>
<?php if(!empty($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
<form method="post">
  <?php while($c = $candidates->fetch_assoc()): ?>
    <div class="form-check mb-2">
      <input class="form-check-input" type="radio" name="candidate" id="c<?php echo $c['id']; ?>" value="<?php echo $c['id']; ?>" required>
      <label class="form-check-label" for="c<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name'].' ('.$c['party'].')'); ?></label>
    </div>
  <?php endwhile; ?>
  <button class="btn btn-primary" name="vote">Submit Vote</button>
</form>
<?php include '../includes/footer.php'; ?>