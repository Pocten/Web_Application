<?php
  // Settings come from the environment (see compose.yaml); no password is kept in the code.
  $host = getenv('DB_HOST') ?: 'localhost';
  $db = getenv('DB_NAME') ?: 'alkas';
  $user = getenv('DB_USER') ?: 'alkas';
  $password = getenv('DB_PASSWORD') ?: '';

  $dsn = 'mysql:host='.$host.';dbname='.$db.';charset=utf8mb4';
  $pdo = new PDO($dsn, $user, $password);
?>
