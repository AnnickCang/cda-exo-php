<?php

require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';

?>

<div class="container" style="margin-bottom: 20px;">
  <h1>Ajouter un film</h1>
  <h2>Recherchez-le sur OMDB</h2>

  <form action="index.php" method="get">
    <!-- 
    deux inputs cachés juste pour envoyer des valeurs pour le $_GET 
    en plus de l'input search qui sera visible
    C'est comme si on écrivait dans le form :
      action="index.php?action=addMovie&page=movie&search="
     -->
    <input type="hidden" name="action" value="addMovie">
    <input type="hidden" name="page" value="movie">

    <div class="input-group">
      <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($this->search) ?>" placeholder="Titre du film">
      <span class="input-group-btn">
        <button class="btn btn-primary" type="submit">Rechercher</button>
      </span>
    </div>
  </form>
</div>

<?php

if (!empty($this->searchResult)) { ?>

  <div class="row" style="display: flex; gap: 10px;">

  <?php foreach($this->searchResult as $movie) { ?>
    <div class="card" style="width: 18rem;">
      <img 
        class="card-img-top"
        src="<?= htmlspecialchars($movie['Poster']) ?>"
        alt="Affiche de <?= htmlspecialchars($movie['Title']) ?>"
      >
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($movie['Title']) ?></h5>
        <p class="card-text"><?= htmlspecialchars($movie['Year']) ?></p>
        <form action= "index.php?page=movie&action=addMovie" method="post">
          <input type="hidden" name="imdbID" value="<?= htmlspecialchars($movie['imdbID']) ?>">
          <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
      </div>
    </div>
  <?php
  }
  ?>

  </div>

<?php
}
?>

<?php
require_once 'src/view/partial/_footer.php';
?>