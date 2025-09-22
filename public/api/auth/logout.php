<?php
require_once __DIR__ . '/../../../lib/Auth.php';
require_once __DIR__ . '/../../../lib/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(['error' => 'Method not allowed'], 405);
}

Auth::logout();
json_response(['ok' => true]);
