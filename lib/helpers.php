<?php
function load_config(): array {
  $path = __DIR__ . '/../config/config.php';
  if (!file_exists($path)) {
    $path = __DIR__ . '/../config/config.sample.php';
  }
  return require $path;
}

function start_secure_session(): void {
  $config = load_config();
  $cookieParams = session_get_cookie_params();
  session_set_cookie_params([
    'lifetime' => $config['app']['cookie_lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $config['app']['cookie_domain'] ?: $cookieParams['domain'],
    'secure' => (bool)$config['app']['cookie_secure'],
    'httponly' => true,
    'samesite' => $config['app']['cookie_samesite']
  ]);
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
}

function json_response($data = null, int $status = 200): void {
  http_response_code($status);
  header('Content-Type: application/json');
  echo json_encode($data ?? new stdClass());
  exit;
}

function require_post_json(): array {
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true);
  if (!is_array($data)) {
    json_response(['error' => 'Invalid JSON body'], 400);
  }
  return $data;
}
