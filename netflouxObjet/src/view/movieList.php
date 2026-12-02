<?php

require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
require_once 'src/view/partial/_common-const.php';

?>

<div class="container">
  <h1>Liste des films</h1>

  <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 20px;">

    <?php 
    if (isset($this->movies)) {
      foreach ($this->movies as $movie) { ?>
        <div class="card" style="width: 18rem;">
          <?php if (!empty($movie[MOVIE_PICTURE_KEYNAME])) { ?>
              <img 
                class="card-img-top"
                src="<?= htmlspecialchars($movie[MOVIE_PICTURE_KEYNAME]) ?>"
                alt="<?= htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]) ?>"
              >
          <?php } ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]) ?></h5>
            <p class="card-text"><?= htmlspecialchars($movie[MOVIE_SUMMARY_KEYNAME]) ?></p>
            <a href="index.php?page=movie&action=details&id=<?= $movie[MOVIE_ID_KEYNAME] ?>" class="btn btn-primary">Consulter</a>
          </div>
        </div>
    <?php 
      }
    }
    ?>

  </div>

</div>

<?php
  require_once 'src/view/partial/_footer.php';
?>