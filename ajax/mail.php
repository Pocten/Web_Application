<?php
  require_once '../blocks/session.php';

  $username = field('username');
  $email = filter_var(field('email'), FILTER_SANITIZE_EMAIL);
  $mess = field('mess');

  $error = '';
  if(mb_strlen($username) <= 3)
    $error = 'Zadejte jmeno';
  else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    $error = 'Zadejte e-mail';
  else if(mb_strlen($mess) <= 3)
    $error = 'Zadejte svoji zprávu';

  if($error != '') {
    echo $error;
    exit();
  }

  $my_email = "neohawk51@gmail.com";
  $subject = "=?utf-8?B?".base64_encode("Новое сообщение с сайта")."?=";
  $headers = "From: $email\r\nReply-to: $email\r\nContent-type: text/html; charset=utf-8\r\n";

  if(!@mail($my_email, $subject, h($mess), $headers)) {
    echo 'Zprávu se teď nepodařilo odeslat';
    exit();
  }

  echo 'Hotovo';
?>
