<?php
  // Who is signed in is remembered on the server. A cookie with the login alone could be written by anyone.
  if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 3600 * 24 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    ini_set('session.gc_maxlifetime', (string) (3600 * 24 * 30));
    ini_set('session.use_strict_mode', '1');
    session_start();
  }

  function current_user(): ?string {
    return $_SESSION['login'] ?? null;
  }

  /** Text written by people goes to the page only through this. */
  function h($text): string {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
  }

  function field(string $name): string {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
  }
?>
