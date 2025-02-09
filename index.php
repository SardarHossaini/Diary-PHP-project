<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Diary Project</title>
    <link rel="stylesheet" href="../style/style.css" />
    <link rel="stylesheet" href="../fontawasome/css/all.css" />
  </head>
  <body>
    <nav>
      <a href="index.php" class="nav-brand">
        <span class="fab fa-42-group logo"></span>
        sardar
      </a>
      <a href="form.php" class="button">
        <span class="fa fa-add"></span>
        New Enter
      </a>
    </nav>
    <main>
      <div class="container">
        <h1 class="main-header">Entries</h1>
        <?php foreach ($results as $result):?>
        <div class="card">
          <div class="card_image-container">
            <img class="card_image" src="images/<?= $result['image_name'] ?>" alt="" />
          </div>
          <div class="card_desc-container">
            <div class="card_desc-time"><?= e($result['date'])?></div>
            <h2 class="card_heading"><?= e($result['title']) ?></h2>
            <p class="card_paragraph"><?= nl2br(e($result['message'])) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if($numpage > 1): ?>
        <ul class="pagination">
          <?php if($page>1): ?>
          <li class="pagination_li">
            <a href="/?page=<?= $page-1 ?>" class="pagination-link">◀</a>
          </li>
          <?php endif; ?>
          <?php for($i = 1; $i <= $numpage; $i++):?>
            <li class="pagination_li">
              <a href="/?page=<?= e($i)?>" class="pagination-link <?php if($page==$i):?>pagination_link-active<?php endif ?>"><?= e($i)?></a>
            </li>
          <?php endfor ?>
          <?php if($page<$numpage):?>
          <li class="pagination_li">
            <a href="/?page=<?= $page+1 ?>" class="pagination-link">▶</a>
          </li>
          <?php endif; ?>
        </ul>
        <?php endif; ?>
      </div>
    </main>
<footer class="footer">
      <div class="container">
        <h3 class="footer_heading">PHP diary project</h3>
        <p class="footer_desc">
          Lorem ipsum dolor sit amet, consectetur adipisicing elit. Laborum
          veniam quos fugit laboriosam aperiam deserunt consectetur dicta quas,
          adipisci earum!
        </p>
      </div>
    </footer>
  </body>
</html>