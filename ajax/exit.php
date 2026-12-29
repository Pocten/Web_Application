<?php
  require_once '../blocks/session.php';
  $_SESSION = [];
  session_destroy();
  echo true;
?>
