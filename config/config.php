<?php
return [
  'db' => [
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'swaragh',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
  ],
  'app' => [
    'base_url' => 'http://localhost:8000',
    'cookie_secure' => false,
    'cookie_domain' => '',
    'cookie_samesite' => 'Lax',
    'cookie_lifetime' => 604800
  ],
  'email' => [
    'from' => 'no-reply@swaragh.local',
    'log_to_file' => true,
    'log_path' => __DIR__ . '/../storage/mail.log'
  ]
];
