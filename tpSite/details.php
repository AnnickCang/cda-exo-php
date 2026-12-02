<?php
require_once "head.php";
require_once "header.php";

const MAX_STARS = 5;
const TRAILER_ID_START_WITH = "?v=";

const MSG_NO_MOVIE_INFO = "Aucune information trouvée pour ce film.";
const MSG_NO_TRAILER = "Trailer non disponible";
const MSG_UNKNOWN_MOVIE = "Film inconnu";
const MSG_NO_IMAGE_FOR = "pas d'image pour ";
const MSG_MOVIE_IMAGE_FOR = "Image du film ";

const MSG_MOVIE_SEEN = "Vu";
const MSG_MOVIE_NOT_SEEN = "Non vu";
const MSG_IS_WATCHED_ERR = "Erreur lors de la mise à jour de la visualisation du film.";

const MSG_RANK_ERR = "Erreur lors de la notation du film.";
const MSG_WRONG_RANK = "La note doit être un nombre entier compris entre 1 et " . MAX_STARS . ".";

const MSG_DELETE_CONFIRM = "Voulez-vous vraiment supprimer ce film ?";
const MSG_DELETE_ERR = "Une erreur est survenue lors de la suppression du film (le film n'a pas pu être supprimé).";

const LBL_RANK = "Noter le film";

const RANK = "rank";
const BTN_RANK = "btn-rank";
const BTN_SEEN_STATUS = "btn-seen-status";
const BTN_NOT_SEEN_STATUS = "btn-not-seen-status";
const BTN_DELETE = "btn-delete";
const BTN_MODIFY = "btn-modify";

const BTN_TXT_SAVE_RANK = "Enregistrer la note";
const BTN_TXT_MOVIE_MARK_AS_SEEN = "Marquer comme vu";
const BTN_TXT_MOVIE_MARK_AS_NOT_SEEN = "Marquer comme non vu";

const MSG_MOVIE_MARKED_AS_SEEN = "Le film a été marqué comme vu.";
const MSG_MOVIE_MARKED_AS_NOT_SEEN = "Le film a été marqué comme non vu.";
const MSG_MOVIE_RANKED = "Le film a bien été noté.";


if (!isset($_SESSION[SESSION_USER])) {
  header(LOCATION_SIGNIN);
  exit;
}

if (!isset($_GET[GP_MOVIE_ID])) {
  header(LOCATION_LIST);
  exit;
}

// Modification d'un film
if (isset($_POST[BTN_MODIFY])) {
  header(LOCATION_ADD . '?' . GP_IS_EDIT . '=' . $_GET[GP_MOVIE_ID]);
  exit;
}

// Suppression du film
if (isset($_POST[BTN_DELETE])) {
  try {

      // Vérification de l'existence du film avant sa suppression
      $request = $db->prepare('SELECT * FROM movie WHERE movie_id = ?');
      $request->execute([$_GET[GP_MOVIE_ID]]);
      $movieToDelete = $request->fetch();

      if ($movieToDelete) {

          // Suppression de son affiche si elle existe
          $request = $db->prepare('SELECT movie_picture FROM movie WHERE movie_id = ?');
          $request->execute([$_GET[GP_MOVIE_ID]]);
          $picture = $request->fetch();
          $path = PICTURES_FOLDER_PATH . $picture[MOVIE_PICTURE_KEYNAME];

          // Suppression du film
          $request = $db->prepare('DELETE FROM movie WHERE movie_id = ?');
          $request->execute([$_GET[GP_MOVIE_ID]]);

          // Suppression de l'affiche
          if ($picture && file_exists($path)) {
            unlink($path);
          }

          // Redirection vers la liste des films
          header(LOCATION_LIST . '?' . GP_DELETED .'=1');
          exit;
      } else {

          // Redirection vers la liste des films
          header(LOCATION_LIST . '?' . GP_DELETED .'=0');
          exit;

      }

  } catch (PDOException $e) {

      echo ERR_START_MSG . $e->getMessage();
      $alertError = MSG_DELETE_ERR;

  }
}

// Le film marqué comme "vu" passe en "non vu"
if (isset($_POST[BTN_SEEN_STATUS])) {
  try {

      $request = $db->prepare('UPDATE movie SET movie_is_watched = ? WHERE movie_id = ?');
      $request->execute([0, $_GET[GP_MOVIE_ID]]);

      $alertSuccess = MSG_MOVIE_MARKED_AS_NOT_SEEN;

  } catch (PDOException $e) {

      echo ERR_START_MSG . $e->getMessage();
      $alertError = MSG_IS_WATCHED_ERR;

  }
}
// Le filme marqué comme "non vu" pass en "vu"
if (isset($_POST[BTN_NOT_SEEN_STATUS])){
  try {

      $request = $db->prepare('UPDATE movie SET movie_is_watched = ? WHERE movie_id = ?');
      $request->execute([1, $_GET[GP_MOVIE_ID]]);

      $alertSuccess = MSG_MOVIE_MARKED_AS_SEEN;

  } catch (PDOException $e) {

      echo ERR_START_MSG . $e->getMessage();
      $alertError = MSG_IS_WATCHED_ERR;

  }
}

// Mise à jour de la notation du film
if (isset($_POST[BTN_RANK])) {
  try {
    
    // Toujours vérifier les données en entrée, même avec une liste de valeurs prédéfinies (l'utilisateur peut modifier la valeur en affichant le code source et valider)
    $rank = filter_var($_POST[RANK], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => MAX_STARS]]);
    if ($rank === false) {
      
        $alertError = MSG_WRONG_RANK ;

    } else {

        $request = $db->prepare('UPDATE movie SET movie_rank = ? WHERE movie_id = ?');
        $request->execute([$rank, $_GET[GP_MOVIE_ID]]);

        $alertSuccess = MSG_MOVIE_RANKED;

    }
  } catch (PDOException $e) {

      echo ERR_START_MSG . $e->getMessage();
      $alertError = MSG_RANK_ERR;

  }
}

$movieExists = true;
$movieTitle = MSG_UNKNOWN_MOVIE;
try {

    $request = $db->prepare('SELECT * FROM movie INNER JOIN category ON id_category = category_id WHERE movie_id = ?');
    $request->execute([$_GET[GP_MOVIE_ID]]);
    $movie = $request->fetch();

    if (!$movie) {

      $alertError = MSG_NO_MOVIE_INFO;
      $movieExists = false;

    } else {
      
      $movieTitle = htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]);
    }

} catch (PDOException $e) {

    echo ERR_START_MSG . $e->getMessage();
    $alertError = MSG_NO_MOVIE_INFO;
    $movieExists = false;

}

require_once "alert.php";
?>
  <main class="container">
    <h1><?= $movieTitle ?></h1>
    
    <?php if ($movieExists) { ?>
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between;">
          <div id="affiche">
            <?php if (!empty($movie[MOVIE_PICTURE_KEYNAME])) { ?>
              <img style="width: 500px; height: 800px;" src="<?= PICTURES_FOLDER_PATH . htmlspecialchars($movie[MOVIE_PICTURE_KEYNAME]) ?>" alt="<?= MSG_MOVIE_IMAGE_FOR . htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]) ?>">
            <?php } else {
              echo "<p>" . MSG_NO_IMAGE_FOR . htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]) . "</p>";
            } ?>
          </div>
          <div id="libelles">
            <ul class="list-group">
              <!-----------------
              ** RESUME DU FILM **
              ------------------->
              <li class="list-group-item"><?= htmlspecialchars($movie[MOVIE_SUMMARY_KEYNAME]) ?></li>
              
              <!---------------------
              ** CATEGORIE DU FILM **
              ----------------------->
              <li class="list-group-item"><?= htmlspecialchars($movie[MOVIE_CATEGORY_KEYNAME]) ?></li>
              
              <!---------------------
              ** FILM VU OU PAS VU **
              ----------------------->
              <li class="list-group-item"><?= $movie[MOVIE_IS_WATCHED_KEYNAME] === 0 ? MSG_MOVIE_NOT_SEEN : MSG_MOVIE_SEEN ?>
                <form action="" method="post">
                  <?php
                    $btn_text = $movie[MOVIE_IS_WATCHED_KEYNAME] === 0 ? BTN_TXT_MOVIE_MARK_AS_SEEN : BTN_TXT_MOVIE_MARK_AS_NOT_SEEN;
                    $btn_id = $movie[MOVIE_IS_WATCHED_KEYNAME] === 0 ? BTN_NOT_SEEN_STATUS : BTN_SEEN_STATUS;
                  ?>
                  <button type="submit" class="btn btn-primary" name=<?= $btn_id ?>><?= $btn_text ?></button>
                </form>
              </li>

              <!--------------------
              ** NOTATION DU FILM **
              ---------------------->
              <li class="list-group-item">Note :
                <?php
                  $selectedRank = 0;
                  if ($movie[MOVIE_RANK_KEYNAME] === 0) {
                      echo "Pas de note";
                  } else {
                      $compteurEtoiles = 0;
                      for ($i = 0; $i < $movie[MOVIE_RANK_KEYNAME]; $i++) { ?>
                        <img src="public/icones/star-solid-full.svg" alt="pas d'etoile">
                      <?php 
                        $compteurEtoiles++;
                      }
                      for ($i = $compteurEtoiles; $i < MAX_STARS; $i++) { ?>
                        <img src="public/icones/star-regular-full.svg" alt="pas d'etoile">
                      <?php
                      }
                      $selectedRank = $movie[MOVIE_RANK_KEYNAME];
                  }
                  ?>

                  <form action="" method="post">
                    <div class="form-group">
                      <label for=<?= RANK ?>><?= LBL_RANK ?></label>
                      <select class="form-control" name=<?= RANK ?> id=<?= RANK ?>>
                        <?php 
                        for($i = 0; $i < MAX_STARS; $i++) { ?>
                          <option
                            value="<?= ($i + 1) ?>"
                            <?php
                              if ($selectedRank === ($i + 1)) { ?>
                                selected
                            <?php } ?>
                          >
                            <?= ($i + 1) ?>
                          </option>
                        <?php } ?>
                      </select>
                    </div>

                    <button type="submit" class="btn btn-primary" name=<?= BTN_RANK ?>><?= BTN_TXT_SAVE_RANK ?></button>
                  </form>
              </li>
              
              <!-----------------
              ** DUREE DU FILM **
              ------------------->
              <li class="list-group-item">Durée : <?= htmlspecialchars($movie[MOVIE_TIME_KEYNAME]) ?></li>

              <!-------------------
              ** TRAILER DU FILM **
              --------------------->
              <?php
                $trailerIdPosition = strpos(htmlspecialchars($movie[MOVIE_TRAILER_KEYNAME]), TRAILER_ID_START_WITH);
                if ($trailerIdPosition) {
                  $trailerId = substr(htmlspecialchars($movie[MOVIE_TRAILER_KEYNAME]), ($trailerIdPosition + mb_strlen(TRAILER_ID_START_WITH)));
                ?>
                  <li class="list-group-item">
                    <iframe width="560"
                            height="315"
                            src="https://www.youtube.com/embed/<?= $trailerId ?>"
                            title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                    </iframe>
                  </li>
                <?php } else { ?>
                  <li class="list-group-item"><?= MSG_NO_TRAILER ?></li>
                <?php } ?>

              <!-----------------
              ** ANNEE DU FILM **
              ------------------->
              <li class="list-group-item">Année : <?= htmlspecialchars($movie[MOVIE_YEAR_KEYNAME]) ?></li>
            </ul>

            <!---------------------------------
            ** MODIFIER OU SUPPRIMER LE FILM **
            ----------------------------------->
            <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                <?php $btnSize = 100; ?>
                <!-- Modifier le film -->
                <form action="" method="post">
                  <button type="submit" class="btn btn-secondary" name="<?= BTN_MODIFY ?>" style="width: <?= $btnSize ?>px;">Modifier</button>
                </form>

                <!-- Supprimer le film -->
                <form action="" method="post" onsubmit="return confirm('<?= MSG_DELETE_CONFIRM ?>');">
                  <button type="submit" class="btn btn-danger" name="<?= BTN_DELETE ?>" style="width: <?= $btnSize ?>px;">Supprimer</button>
                </form>
            </div>

          </div>
        </div>
    <?php } ?>
  </main>
<?php
require_once "footer.php";
?>