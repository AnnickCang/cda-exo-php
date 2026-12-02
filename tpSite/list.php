<?php
require_once "head.php";
require_once "header.php";

const MSG_GET_MOVIES_ERR = "Une erreur est survenue lors de la récupération des films.";
const MSG_MOVIE_DELETED_OK = "Le film a bien été supprimé.";
const MSG_CANT_DELETE_MOVIE = "Ce film n'existe pas, impossible de le supprimer.";

if (!isset($_SESSION[SESSION_USER])) {
  header(LOCATION_SIGNIN);
  exit;
}

if (isset($_GET[GP_DELETED])) {
  if ($_GET[GP_DELETED] === '1') {
      $alertSuccess = MSG_MOVIE_DELETED_OK;
  } else {
      $alertError = MSG_CANT_DELETE_MOVIE;
  }
}

try {
  $request = $db->query('SELECT * FROM movie');
  $movies = $request->fetchAll();
  $nbMovies = count($movies);

  $plus = $nbMovies > 1 ? "s" : "";
  //$alertSuccess = "$nbMovies film$plus";
  $alertSuccess = $alertSuccess === null ? "$nbMovies film$plus" : $alertSuccess . " $nbMovies film$plus";

} catch (PDOException $e) {
  echo 'Erreur : ' . $e->getMessage();
  $alertError = MSG_GET_MOVIES_ERR;
}

include_once "alert.php";
?>
  <main class="container">
    <h1>Liste des films</h1>

    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 20px;">

      <?php 
      if (isset($movies)) {
        foreach ($movies as $movie) { ?>
          <div class="card" style="width: 18rem;">
            <!-- htmlspecialchars : encapsuler les données provenant de l'extérieur pour éviter les injections malveillantes -->
            <?php if (!empty($movie[MOVIE_PICTURE_KEYNAME])) { ?>
                <img class="card-img-top" src="<?= PICTURES_FOLDER_PATH . htmlspecialchars($movie[MOVIE_PICTURE_KEYNAME]) ?>" alt="<?= htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]) ?>">
            <?php } ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]) ?></h5>
              <p class="card-text"><?= htmlspecialchars($movie[MOVIE_SUMMARY_KEYNAME]) ?></p>
              <a href="details.php?id=<?= $movie[MOVIE_ID_KEYNAME] ?>" class="btn btn-primary">Consulter</a>
            </div>
          </div>
      <?php 
        }
      }
      ?>

    </div>
  </main>
<?php
require_once "footer.php";
?>