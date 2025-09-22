<?php
require_once __DIR__ . '/../../../lib/helpers.php';
require_once __DIR__ . '/../../../lib/Auth.php';
require_once __DIR__ . '/../../../lib/DB.php';

header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(['error' => 'Method not allowed'], 405);
}

$data = require_post_json();
$email = isset($data['email']) ? trim($data['email']) : '';
$password = isset($data['password']) ? (string)$data['password'] : '';
$remember = !empty($data['remember']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
  json_response(['error' => 'Invalid credentials'], 422);
}

Auth::bootstrap_admin_if_needed();
$user = Auth::find_user_by_email($email);
if (!$user || !password_verify($password, $user['password_hash'])) {
  json_response(['error' => 'Incorrect email or password'], 401);
}

Auth::create_session($user);
if ($remember) {
  $token = Auth::generate_remember_token((int)$user['id']);
  Auth::set_remember_cookie($token);
}

json_response(['ok' => true]);
