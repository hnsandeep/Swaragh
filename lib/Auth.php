<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/helpers.php';

class Auth {
  public static function bootstrap_admin_if_needed(): void {
    $pdo = DB::pdo();
    $count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($count === 0) {
      $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, can_create, can_view, can_edit, can_delete) VALUES (?, ?, ?, ?, 1, 1, 1, 1)');
      $stmt->execute(['Administrator', 'admin@example.com', password_hash('Admin@123', PASSWORD_DEFAULT), 'admin']);
    }
  }

  public static function find_user_by_email(string $email): ?array {
    $stmt = DB::pdo()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    return $user ?: null;
  }

  public static function create_session(array $user): void {
    start_secure_session();
    $_SESSION['user'] = [
      'id' => (int)$user['id'],
      'name' => $user['name'],
      'email' => $user['email'],
      'role' => $user['role'],
      'can_create' => (int)$user['can_create'] === 1,
      'can_view' => (int)$user['can_view'] === 1,
      'can_edit' => (int)$user['can_edit'] === 1,
      'can_delete' => (int)$user['can_delete'] === 1
    ];
  }

  public static function generate_remember_token(int $userId): string {
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    $stmt = DB::pdo()->prepare('INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 7 DAY))');
    $stmt->execute([$userId, $hash]);
    return $token;
  }

  public static function set_remember_cookie(string $token): void {
    $config = load_config();
    setcookie('remember', $token, [
      'expires' => time() + $config['app']['cookie_lifetime'],
      'path' => '/',
      'domain' => $config['app']['cookie_domain'] ?: '',
      'secure' => (bool)$config['app']['cookie_secure'],
      'httponly' => true,
      'samesite' => $config['app']['cookie_samesite']
    ]);
  }

  public static function clear_remember_cookie(): void {
    setcookie('remember', '', time() - 3600, '/');
  }

  public static function try_login_with_remember(): bool {
    start_secure_session();
    if (!empty($_SESSION['user'])) return true;
    if (empty($_COOKIE['remember'])) return false;
    $hash = hash('sha256', $_COOKIE['remember']);
    $stmt = DB::pdo()->prepare('SELECT rt.user_id, u.* FROM remember_tokens rt JOIN users u ON u.id = rt.user_id WHERE rt.token_hash = ? AND rt.expires_at > NOW() LIMIT 1');
    $stmt->execute([$hash]);
    $row = $stmt->fetch();
    if ($row) {
      self::create_session($row);
      return true;
    }
    return false;
  }

  public static function require_auth(): void {
    start_secure_session();
    if (empty($_SESSION['user'])) {
      if (self::try_login_with_remember()) return;
      header('Location: /index.php');
      exit;
    }
  }

  public static function logout(): void {
    start_secure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    self::clear_remember_cookie();
  }
}
