<?php
require_once __DIR__ . '/../lib/Auth.php';
Auth::require_auth();
$user = $_SESSION['user'];
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Swaragh</a>
    <div class="d-flex">
      <span class="navbar-text me-3">Hello, <?php echo htmlspecialchars($user['name']); ?></span>
      <button id="logout" class="btn btn-outline-light btn-sm">Logout</button>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="list-group">
    <a href="/profile.php" class="list-group-item list-group-item-action">Profile - View/Modify</a>
    <a href="/reset-password.php" class="list-group-item list-group-item-action">Reset Password</a>
    <a href="/enquiry-add.php" class="list-group-item list-group-item-action">Add Enquiry</a>
    <a href="/enquiry-list.php" class="list-group-item list-group-item-action">Enquiry list</a>
    <?php if ($user['role'] === 'admin' || $user['can_create']) { ?>
    <a href="/users.php" class="list-group-item list-group-item-action">Add User</a>
    <?php } ?>
    <a href="/tasks.php" class="list-group-item list-group-item-action">Checklist / Tasks</a>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
  $('#logout').on('click', function(){
    $.post('/api/auth/logout.php').always(function(){
      window.location.href = '/index.php';
    });
  });
</script>
</body>
</html>
