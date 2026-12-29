<?php
  require_once '../blocks/session.php';

  $username = field('username');
  $email = filter_var(field('email'), FILTER_SANITIZE_EMAIL);
  $login = field('login');
  $pass = field('pass');

  $error = '';
  if(mb_strlen($username) <= 3)
    $error = 'Jmeno nesmí mít méně než 4 znaky';
  else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    $error = 'Zadejte e-mail ve formatu test@example.com';
  else if(!preg_match('/^[A-Za-z0-9]{4,}$/', $login))
    $error = 'Login nesmí mít méně než 4 znaky (písmena a číslice)';
  else if(mb_strlen($pass) <= 3)
    $error = 'Heslo nesmí mít méně než 4 znaky';

  if($error != '') {
    echo $error;
    exit();
  }

  require_once '../mysql_connect.php';

  $query = $pdo->prepare('SELECT COUNT(*) FROM users WHERE login = ?');
  $query->execute([$login]);
  if($query->fetchColumn() > 0) {
    echo 'Tento login je už obsazený';
    exit();
  }

  $query = $pdo->prepare('INSERT INTO users(name, email, login, pass) VALUES(?, ?, ?, ?)');
  $query->execute([$username, $email, $login, password_hash($pass, PASSWORD_DEFAULT)]);

  echo 'Hotovo';
?>
