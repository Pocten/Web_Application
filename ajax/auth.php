<?php
  require_once '../blocks/session.php';

  $login = field('login');
  $pass = field('pass');

  $error = '';
  if(mb_strlen($login) <= 3)
    $error = 'Zadejte login';
  else if(mb_strlen($pass) <= 3)
    $error = 'Zadejte heslo';

  if($error != '') {
    echo $error;
    exit();
  }

  require_once '../mysql_connect.php';

  $query = $pdo->prepare('SELECT login, pass FROM users WHERE login = ?');
  $query->execute([$login]);
  $user = $query->fetch(PDO::FETCH_OBJ);

  if(!$user || !password_verify($pass, $user->pass))
    echo 'Tento uživatel neexistuje';
  else {
    session_regenerate_id(true);
    $_SESSION['login'] = $user->login;
    echo 'Hotovo';
  }
?>
