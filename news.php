<?php
  require_once __DIR__ . '/blocks/session.php';
  require_once 'mysql_connect.php';

  $id = (int) ($_GET['id'] ?? 0);
  $query = $pdo->prepare('SELECT * FROM `articles` WHERE `id` = :id');
  $query->execute(['id' => $id]);
  $article = $query->fetch(PDO::FETCH_OBJ);

  if (!$article) {
    http_response_code(404);
    require 'error.php';
    exit();
  }

  // comments are for people who are signed in
  if (current_user() !== null && field('username') !== '' && field('mess') !== '') {
    $query = $pdo->prepare('INSERT INTO comments(name, mess, article_id) VALUES(?, ?, ?)');
    $query->execute([field('username'), field('mess'), $id]);
    header("Location: news.php?id=$id");
    exit();
  }
?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <?php
    $website_title = h($article->title);
    require 'blocks/head.php';
  ?>
</head>
<body>
  <?php require 'blocks/header.php'; ?>

  <main class="container mt-5">
    <div class="row">
      <div class="col-md-8 mb-3">
        <div class="jumbotron">
          <h1><?=h($article->title)?></h1>
          <p><b>Autor článku:</b> <mark><?=h($article->avtor)?></mark></p>
          <?php
            $date = date('j. ', $article->date);
            $array = ["Ledna", "Února", "Března", "Dubna", "Května", "Června", "Července", "Srpna", "Září", "Října", "Listopadu", "Prosince"];
            $date .= $array[(int) date('n', $article->date) - 1];
            $date .= date(' H:i', $article->date);
          ?>
          <p><b>Čas publikace:</b> <u><?=$date?></u></p>
          <p>
            <?=nl2br(h($article->intro))?>
            <br><br>
            <?=nl2br(h($article->text))?>
          </p>
        </div>

        <?php
          if (current_user() !== null):
        ?>

        <h3 class="mt-5">Komentáře</h3>
        <form action="news.php?id=<?=$id?>" method="post">
          <label for="username">Váše jmeno:</label>
          <input type="text" name="username" value="<?=h(current_user())?>" id="username" class="form-control">

          <label for="mess">Zpráva:</label>
          <textarea name="mess" id="mess" class="form-control"></textarea>

          <button type="submit" id="mess_send" class="btn btn-success mt-3 mb-5">
            Přidat komentář
          </button>
        </form>

        <?php
          else:
        ?>

        <div class="alert alert-danger mb-5" role="alert">
          <p>Pokud chcete psát komentáře - <a href="reg.php">zaregistrujte se</a></p>
        </div>

        <?php endif; ?>


        <?php


          $sql = 'SELECT * FROM `comments` WHERE `article_id` = :id ORDER BY `id` DESC';
          $query = $pdo->prepare($sql);
          $query->execute(['id' => $id]);
          $comments = $query->fetchAll(PDO::FETCH_OBJ);

          

          foreach ($comments as $comment) {
            echo "<div class='alert alert-info mb-2'>
              <h4>".h($comment->name)."</h4>
              <p>".nl2br(h($comment->mess))."</p>
            </div>";
          }
        ?>
      </div>

      <?php require 'blocks/aside.php'; ?>
    </div>
  </main>

  <?php require 'blocks/footer.php'; ?>

<script>
  if ( window.history.replaceState ) {
    window.history.replaceState( null, null, window.location.href );
  }
</script>

</body>
</html>
