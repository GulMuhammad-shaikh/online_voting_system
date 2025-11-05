<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
  </head>
  <body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="/index.php">VotingSys</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <?php if(isset($_SESSION['admin_logged']) && $_SESSION['admin_logged']): ?>
            <li class="nav-item"><a class="nav-link" href="/admin/dashboard.php">Admin Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="/admin/view_candidates.php">Candidates</a></li>
            <li class="nav-item"><a class="nav-link" href="/logout.php">Logout</a></li>
          <?php elseif(isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="/users/vote.php">Vote</a></li>
            <li class="nav-item"><a class="nav-link" href="/users/result.php">Results</a></li>
            <li class="nav-item"><a class="nav-link" href="/logout.php">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/users/register.php">Register</a></li>
            <li class="nav-item"><a class="nav-link" href="/users/login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container my-4">