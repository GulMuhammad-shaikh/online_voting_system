<?php
include '../config/db.php';
session_start();
if(isset($_POST['register'])){
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  if($username=='' || $email=='' || $password=='') $err='All fields required';
  else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param('sss',$username,$email,$hash);
    if($stmt->execute()){
      $msg='Registered successfully. Please login.';
    } else $err='Error: '.$conn->error;
  }
}
include '../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Register</h3>
    <?php if(!empty($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
    <form method="post">
      <div class="mb-3"><input class="form-control" name="username" placeholder="Username" required></div>
      <div class="mb-3"><input class="form-control" name="email" placeholder="Email" required></div>
      <div class="mb-3"><input type="password" class="form-control" name="password" placeholder="Password" required></div>
      <button class="btn btn-success" name="register">Register</button>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>