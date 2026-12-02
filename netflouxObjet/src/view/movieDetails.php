<?php

require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
require_once 'src/view/partial/_common-const.php';

const MAX_STARS = 5;
const TRAILER_ID_START_WITH = "?v=";

const LBL_RANK = "Noter le film";
const RANK = "rank";

const MSG_NO_TRAILER = "Trailer non disponible";
const MSG_MOVIE_IMAGE_FOR = "Image du film ";
const MSG_NO_IMAGE_FOR = "pas d'image pour ";
const MSG_MOVIE_SEEN = "Vu";
const MSG_MOVIE_NOT_SEEN = "Non vu";
const MSG_DELETE_CONFIRM = "Voulez-vous vraiment supprimer ce film ?";

const BTN_TXT_SAVE_RANK = "Enregistrer la note";
const BTN_TXT_MOVIE_MARK_AS_SEEN = "Marquer comme vu";
const BTN_TXT_MOVIE_MARK_AS_NOT_SEEN = "Marquer comme non vu";

const BTN_RANK = "btn-rank";
const BTN_SEEN_STATUS = "btn-seen-status";
const BTN_NOT_SEEN_STATUS = "btn-not-seen-status";
const BTN_DELETE = "btn-delete";
const BTN_MODIFY = "btn-modify";

?>

<div class="container">
  <?php if (empty($this->movieDetails)) { ?>
      <h1>Film inconnu</h1>
  <?php
  } else { 
    $movie = $this->movieDetails;
  ?>
    <h1><?= htmlspecialchars($this->movieDetails['movie_title']) ?></h1>
    
    <div style="display: flex; justify-content: space-between; gap: 10px;">
      <div id="affiche">
        <?php if (!empty($movie[MOVIE_PICTURE_KEYNAME])) { ?>
          <img
              style="width: 300px; height: 500px;"
              src="<?= htmlspecialchars($movie[MOVIE_PICTURE_KEYNAME]) ?>"
              alt="<?= MSG_MOVIE_IMAGE_FOR . htmlspecialchars($movie[MOVIE_TITLE_KEYNAME]) ?>"
          >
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
            <form action="index.php?page=movie&action=seen" method="post">
              <?php
                $btn_text = $movie[MOVIE_IS_WATCHED_KEYNAME] === 0 ? BTN_TXT_MOVIE_MARK_AS_SEEN : BTN_TXT_MOVIE_MARK_AS_NOT_SEEN;
                $btn_id = $movie[MOVIE_IS_WATCHED_KEYNAME] === 0 ? BTN_NOT_SEEN_STATUS : BTN_SEEN_STATUS;
              ?>
              <input type="hidden" name="id" value="<?= $movie[MOVIE_ID_KEYNAME] ?>">
              <button type="submit" class="btn btn-primary"><?= $btn_text ?></button>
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

              <form action="index.php?page=movie&action=rank" method="post">
                <input type="hidden" name="id" value="<?= $movie[MOVIE_ID_KEYNAME] ?>">
                <div class="form-group">
                  <label for="<?= RANK ?>"><?= LBL_RANK ?></label>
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

                <button type="submit" class="btn btn-primary"><?= BTN_TXT_SAVE_RANK ?></button>
              </form>
          </li>
          
          <!-----------------
          ** DUREE DU FILM **
          ------------------->
          <li class="list-group-item">Durée : <?= htmlspecialchars($movie[MOVIE_TIME_KEYNAME]) ?></li>

          <!-------------------
          ** TRAILER DU FILM **
          --------------------->
          <li class="list-group-item"><?= $movie[MOVIE_TRAILER_KEYNAME] ?? MSG_NO_TRAILER ?></li>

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
            <form action="index.php?page=movie&action=edit" method="post">
              <input type="hidden" name="id" value="<?= $movie[MOVIE_ID_KEYNAME] ?>">
              <button type="submit" class="btn btn-secondary" style="width: <?= $btnSize ?>px;">Modifier</button>
            </form>

            <!-- Supprimer le film -->
            <form action="index.php?page=movie&action=delete" method="post" onsubmit="return confirm('<?= MSG_DELETE_CONFIRM ?>');">
              <input type="hidden" name="id" value="<?= $movie[MOVIE_ID_KEYNAME] ?>">
              <button type="submit" class="btn btn-danger" style="width: <?= $btnSize ?>px;">Supprimer</button>
            </form>
        </div>

      </div>
    </div>
    <?php 
  }
  ?>
</div>

<?php
  require_once 'src/view/partial/_footer.php';
?>