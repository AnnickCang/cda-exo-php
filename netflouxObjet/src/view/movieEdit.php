<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
require_once 'src/view/partial/_common-const.php'
?>

<div class="container">
  <?php if (empty($this->movieDetails)) { ?>
    <h1>Film inconnu</h1>
  <?php } else { ?>
    <h1><?= htmlspecialchars($this->movieDetails[MOVIE_TITLE_KEYNAME]) ?></h1>
  <?php } ?>
</div>

<?php
require_once 'src/view/partial/_footer.php';
?>