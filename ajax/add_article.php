<?php
  require_once '../blocks/session.php';

  if(current_user() === null) {
    echo 'Nejdřív se přihlaste';
    exit();
  }

  $title = field('title');
  $intro = field('intro');
  $text = field('text');

  $error = '';
  if(mb_strlen($title) < 3)
    $error = 'Zadejte název článku';
  else if(mb_strlen($intro) < 15)
    $error = 'Zadejte intro článku';
  else if(mb_strlen($text) < 20)
    $error = 'Zadejte text článku';

  if($error != '') {
    echo $error;
    exit();
  }

  require_once '../mysql_connect.php';

  $query = $pdo->prepare('INSERT INTO articles(title, intro, text, date, avtor) VALUES(?, ?, ?, ?, ?)');
  $query->execute([$title, $intro, $text, time(), current_user()]);

  echo 'Hotovo';
?>
