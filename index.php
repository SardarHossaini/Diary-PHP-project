<?php include __DIR__ . '/inc/header.inc.php'; ?>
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
<?php
require __DIR__ . '/inc/footer.inc.php';
?>