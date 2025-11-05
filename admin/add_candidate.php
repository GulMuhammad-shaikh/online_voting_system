<?php
include '../config/db.php';
session_start();
if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
  header('Location: ../users/login.php');
  exit;
}
include '../includes/header.php';
if(isset($_POST['add'])){
  $name = trim($_POST['name']);
  $party = trim($_POST['party']);
  if($name=='') $err='Name required';
  else {
    $stmt = $conn->prepare("INSERT INTO candidates (name, party) VALUES (?, ?)");
    $stmt->bind_param('ss', $name, $party);
    if($stmt->execute()) $msg='Candidate added';
    else $err='Error: '.$conn->error;
  }
}
?>
<h3>Add Candidate</h3>
<?php if(!empty($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
<form method="post">
  <div class="mb-3"><input class="form-control" name="name" placeholder="Candidate name" required></div>
  <div class="mb-3"><input class="form-control" name="party" placeholder="Party"></div>
  <button class="btn btn-primary" name="add">Add Candidate</button>
</form>
<?php include '../includes/footer.php'; ?>