<?php
require_once __DIR__ . '/../lib/helpers.php';
start_secure_session();
if (!empty($_SESSION['user'])) {
  header('Location: /dashboard.php');
  exit;
}
$config = load_config();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Swaragh - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h4 class="mb-4 text-center">Login</h4>
            <form id="loginForm" novalidate>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="email" required>
                <div class="invalid-feedback">Valid email is required</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" id="password" minlength="6" required>
                <div class="invalid-feedback">Password is required (min 6 chars)</div>
              </div>
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div id="error" class="alert alert-danger mt-3 d-none"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    (function(){
      const form = $('#loginForm');
      form.on('submit', function(e){
        e.preventDefault();
        form.addClass('was-validated');
        const email = $('#email').val().trim();
        const password = $('#password').val();
        const remember = $('#remember').is(':checked');
        if (!email || !password || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email) || password.length < 6) {
          return;
        }
        $.ajax({
          url: '/api/auth/login.php',
          method: 'POST',
          contentType: 'application/json',
          data: JSON.stringify({ email, password, remember }),
          success: function(){
            window.location.href = '/dashboard.php';
          },
          error: function(xhr){
            const msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Login failed. Please check your credentials.';
            $('#error').text(msg).removeClass('d-none');
          }
        });
      });
    })();
  </script>
</body>
</html>
