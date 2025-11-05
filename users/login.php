<?php
include '../config/db.php';
session_start();
if(isset($_POST['login'])){
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  // check admin first (simple admin demo)
  $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();
  if($adm = $res->fetch_assoc()){
    if(password_verify($password, $adm['password'])){
      $_SESSION['admin_logged'] = true;
      $_SESSION['admin_id'] = $adm['id'];
      header('Location: ../admin/dashboard.php'); exit;
    }
  }
  // normal user login by email
  $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
  $stmt->bind_param('s',$email);
  $stmt->execute();
  $res = $stmt->get_result();
  if($user = $res->fetch_assoc()){
    if(password_verify($password, $user['password'])){
      $_SESSION['user_id'] = $user['id'];
      header('Location: vote.php'); exit;
    } else $err='Invalid credentials';
  } else $err='User not found';
}
include '../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Login</h3>
    <?php if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
    <form method="post">
      <div class="mb-3"><input class="form-control" name="email" placeholder="Email or admin username" required></div>
      <div class="mb-3"><input type="password" class="form-control" name="password" placeholder="Password" required></div>
      <button class="btn btn-primary" name="login">Login</button>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>