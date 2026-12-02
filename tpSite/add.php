<?php
require_once "head.php";
require_once "header.php";

const FILE_SIZE_MAX = 500000;

const MSG_ERR_UPLOAD_PICTURE = "Une erreur est survenue lors de l'envoi de votre image";
const MSG_ERR_FILE_SIZE = "Le fichier est trop volumineux (max " . (FILE_SIZE_MAX / 100) . "ko)";
const MSG_ERR_FILE_EXT_ALLOWED = "Uniquement JPG, JPEG ou PNG";
const MSG_ERR_FILE_NOT_A_PICTURE = "Le fichier n'est pas une image";
const MSG_ERR_FILE_ALREADY_EXISTS = "Un fichier du même nom existe déjà";
const MSG_ERR_ADD_MOVIE = "Une erreur est survenue lors de l'ajout de votre film";
const MSG_ERR_GET_MOVIE_INFO = "Une erreur est survenue lors de la récupération des informations du film.";
const MSG_ERR_CANT_GET_CATEGORIES = "Impossible de récupérer les catégories de film";
const MSG_ERR_UPDATE_MOVIE = "Une erreur est survenue lors de la modification du film ";

const MSG_ADDED = " a été ajouté.";
const MSG_UPDATED = " a été modifié.";

const BTN_ADD_MOVIE = 'btn-add';
const BTN_UPDATE_MOVIE = 'btn-update';

const PICTURE_FILE = 0;
const PICTURE_ERROR_MSG = 1;

const INPUT_TITLE = 'title';
const INPUT_SUMMARY = 'summary';
const INPUT_YEAR = 'year';
const INPUT_TIME = 'time';
const INPUT_TRAILER = 'trailer';
const INPUT_CATEGORY = 'category';
const INPUT_PICTURE = 'picture';
const INPUT_DELETE_PICTURE = 'delete-picture';

function checkFieldsNoEmpty() {

    if (empty($_POST[INPUT_TITLE]) ||
          empty($_POST[INPUT_SUMMARY]) ||
          empty($_POST[INPUT_YEAR]) ||
          empty($_POST[INPUT_TIME]) ||
          empty($_POST[INPUT_TRAILER]) ||
          empty($_POST[INPUT_CATEGORY])
        ) {
          return false;
        }
    return true;

}

function getMovieToUpdate($db) {

  try {

      $request = $db->prepare('SELECT * FROM movie INNER JOIN category ON id_category = category_id WHERE movie_id = ?');
      $request->execute([$_GET[GP_IS_EDIT]]);
      $movieToUpdate = $request->fetch();

      if (!$movieToUpdate) {
          return null;
      }

      return $movieToUpdate;

  } catch (PDOException $e) {
      
      echo ERR_START_MSG . $e->getMessage();
      return null;

  }

}

function checkMoviePictureFile() {

    /*
    L'affiche du film sera enregistré dans le sous dossier public/picture
    On vérifie que ce fichier n'existe pas et satisfait aux contraintes demandées
    avant de l'enregistrer dans ce sous dossier
    */
    
    $file = null;
    $msgError = null;

    // $_FILES[valeur du name dans l'input][clés gérées par $_FILES]
    // var_dump($_FILES) permet de connaître toutes ses clés
    if (!empty($_FILES[INPUT_PICTURE]['name'])) {
      // Récupération de l'extension du fichier image
      $imageFileType = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));
      $targetDir = PICTURES_FOLDER_PATH;
      $fileName = bin2hex(random_bytes(4) . '.' . $imageFileType);
      $targetFile = $targetDir . $fileName;

      // Succession de vérifications sur le fichier
      if ($_FILES[INPUT_PICTURE]['error'] !== UPLOAD_ERR_OK) {
          $msgError = MSG_ERR_UPLOAD_PICTURE;

      } elseif ($_FILES[INPUT_PICTURE]['size'] > FILE_SIZE_MAX) {
          $msgError = MSG_ERR_FILE_SIZE;

      } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png'], true)) {
          $msgError = MSG_ERR_FILE_EXT_ALLOWED;

      } elseif (getimagesize($_FILES[INPUT_PICTURE]['tmp_name']) === false) {
          $msgError = MSG_ERR_FILE_NOT_A_PICTURE;

      } elseif (file_exists($targetFile)) {
          $msgError = MSG_ERR_FILE_ALREADY_EXISTS;

      } elseif (move_uploaded_file($_FILES[INPUT_PICTURE]['tmp_name'], $targetFile)) {
        $file = $fileName;

      } else {
          $msgError = MSG_ERR_UPLOAD_PICTURE;
      }
    }

    return [$file, $msgError];
}

$isExit = false;

// Teste l'existence d'un utilisateur connecté ou pas, si pas connecté, on le renvoie vers la page de création de compte
if (!isset($_SESSION[SESSION_USER])) {
  header(LOCATION_SIGNIN);
  exit;
}

if (isset($_GET[GP_IS_EDIT])) {
    // MODIFICAITON D'UN FILM

    $pageTitle = "Modifier un film";
    $btnText = "Enregistrer les modifications";
    $btnName = BTN_UPDATE_MOVIE;

    // Récupération des informations sur le film à modifier
    $movieToUpdate = getMovieToUpdate($db);
    if (is_null($movieToUpdate)) {
        $isExit = true;
        $alertError = MSG_ERR_GET_MOVIE_INFO;
    } else {

        if (isset($_POST[BTN_UPDATE_MOVIE])) {

            // Enregistrement des modifications apportées
            if (!checkFieldsNoEmpty()) {
            
                $alertError = MSG_FILL_ALL;

            } else {

                $title = $_POST[INPUT_TITLE];
                $summary = $_POST[INPUT_SUMMARY];
                $year = $_POST[INPUT_YEAR];
                $time = $_POST[INPUT_TIME];
                $trailer = $_POST[INPUT_TRAILER];
                $category = $_POST[INPUT_CATEGORY];

                try {
                    // Màj de l'affiche seulement si elle est différente (si champ vide, on garde l'ancienne affiche)
                    $newPictureInfos = checkMoviePictureFile();
                    if (is_null($newPictureInfos[PICTURE_FILE])) {

                        $pictureDeleted = false;  

                        // Si "Supprimer l'affiche est cochée (quand la case n'est pas cochée, sa valeur n'est pas envoyé via $_POST, donc si elle est cochée, $_POST[INPUT_DELETE_PICTURE]) existe)
                        if (isset($_POST[INPUT_DELETE_PICTURE])) {  
                        // Suppression de l'affiche si elle existe
                            if (!is_null($movieToUpdate[MOVIE_PICTURE_KEYNAME])) {
                                $path = PICTURES_FOLDER_PATH . $movieToUpdate[MOVIE_PICTURE_KEYNAME];
                                if (file_exists($path)) {
                                    unlink($path);
                                }
                                $pictureDeleted = true;
                            }
                        }

                        $updateRequest = 'movie_title = ?,
                                          movie_summary = ?,
                                          movie_year = ?,
                                          movie_time = ?,
                                          movie_trailer = ?,
                                          id_category = ?';
                        if ($pictureDeleted) {
                            $updateRequest = $updateRequest . ', movie_picture = null';
                        }

                        $request = $db->prepare('UPDATE movie SET ' . $updateRequest . ' WHERE movie_id = ?');

                        $request->execute([
                          $title,
                          $summary,
                          $year,
                          $time,
                          $trailer,
                          $category,
                          $_GET[GP_IS_EDIT]
                        ]);

                        $alertSuccess = "'" . $title . "'" . MSG_UPDATED;

                        // Récupération des nouvelles infos du film pour la màj de l'affichage
                        $movieToUpdate = getMovieToUpdate($db);
                        if (is_null($movieToUpdate)) {
                            $alertError = MSG_ERR_GET_MOVIE_INFO;
                        }
                    } else {
                        $request = $db->prepare('UPDATE movie SET
                          movie_title = ?,
                          movie_summary = ?,
                          movie_year = ?,
                          movie_time = ?,
                          movie_trailer = ?,
                          id_category = ?,
                          movie_picture = ?
                        WHERE movie_id = ?');
                        $request->execute([
                          $title,
                          $summary,
                          $year,
                          $time,
                          $trailer,
                          $category,
                          $newPictureInfos[PICTURE_FILE],
                          $_GET[GP_IS_EDIT]
                        ]);

                        // Suppression de l'ancien fichier de l'affiche
                        if (!is_null($movieToUpdate[MOVIE_PICTURE_KEYNAME])) {
                            $path = PICTURES_FOLDER_PATH . $movieToUpdate[MOVIE_PICTURE_KEYNAME];
                            if (file_exists($path)) {
                                unlink($path);
                            }
                        }

                        $alertSuccess = "'" . $title . "'" . MSG_UPDATED;

                        // Récupération des nouvelles infos du film pour la màj de l'affichage
                        $movieToUpdate = getMovieToUpdate($db);
                        if (is_null($movieToUpdate)) {
                            $alertError = MSG_ERR_GET_MOVIE_INFO;
                        }
                    }
                } catch (PDOException $e) {
                    echo ERR_START_MSG . $e->getMessage();
                    $alertError = MSG_ERR_UPDATE_MOVIE;
                }
            }

        }
    }


} else {
    // AJOUT D'UN FILM

    $pageTitle = "Ajouter un film";
    $btnText = "Enregistrer";
    $btnName = BTN_ADD_MOVIE;

    // isset() vérifie l'existence d'un élément
    if (isset($_POST[INPUT_TITLE])) {
      if (!checkFieldsNoEmpty()) {

        $alertError = MSG_FILL_ALL;

      } else {

        $title = $_POST[INPUT_TITLE];
        $summary = $_POST[INPUT_SUMMARY];
        $year = $_POST[INPUT_YEAR];
        $time = $_POST[INPUT_TIME];
        $trailer = $_POST[INPUT_TRAILER];
        $category = $_POST[INPUT_CATEGORY];

        // Requête SQL pour enregistrer le film
        try {
            /* L'affiche du film sera enregistré dans le sous dossier public/picture
            On vérifie que ce fichier n'existe pas et satisfait aux contraintes demandées
            avant de l'enregistrer dans ce sous dossier
            */
            $pictureInfos = checkMoviePictureFile();
            $file = $pictureInfos[PICTURE_FILE];
            $alertError = $pictureInfos[PICTURE_ERROR_MSG];

            if (!$alertError) {
                // méthode prepare() : toujours pour éviter les injections SQL
                $request = $db->prepare('INSERT INTO movie(
                  movie_title,
                  movie_summary,
                  movie_year,
                  movie_time,
                  movie_picture,
                  movie_trailer,
                  id_category
                ) 
                VALUES (?, ?, ?, ?, ?, ?, ?)');
                // Exécution de la requête en lui transmettant les valeurs attendues dans le bon ordre, dans un tableau
                $request->execute([
                  $title,
                  $summary,
                  $year,
                  $time,
                  $file,
                  $trailer,
                  $category
                ]);

                $alertSuccess = "'" . $title . "'" . MSG_ADDED;
            }

        } catch (PDOException $e) {

            echo ERR_START_MSG . $e->getMessage();
            $alertError = MSG_ERR_ADD_MOVIE;

        }
      }
    }
}

// Récupération des catégories
try {

    // Pas besoin de terminer la requête SQL par un ;
    $request = $db->query('SELECT * FROM category WHERE category_is_archived = 0');
    $categories = $request->fetchAll();

    if (!$categories) {
      $alertError = $alertError === null ?  MSG_ERR_CANT_GET_CATEGORIES : $alertError . MSG_ERR_CANT_GET_CATEGORIES;
    }
    
    // fetchAll() retourne un tableau à 2 dimensions, pour récupérer plusieurs lignes ou si on ne sait pas combien de lignes sera renvoyées
    // Sinon on utilise fetch() si on ne récupère qu'une seule ligne (avec un WHERE notamment)

} catch (PDOException $e) {

    echo ERR_START_MSG . $e->getMessage();
    $alertError = MSG_ERR_CANT_GET_CATEGORIES;

}

require_once "alert.php";

// Si erreur ou impossibilité de récupérer des informations, pas d'exécution du reste du code
if ($isExit) {
  exit;
}

?>
  <main class="container">
    <h1><?= $pageTitle ?></h1>

    <!-- dans la balise form :
      action="validation.php" quand on valide le formulaire, on arrivera sur la page indiquée dans action
      action ="" : quand on validera le formulaire, ce même formulaire sera rechargé (pour un autre ajout par exemple)
      method="get" ou "post"
        "get" : à la validation du formulaire, les infos seront dans l'url, après un ?
        "post" : on récupère les infos via la requête, sur la page validation.php, il faudra utiliser $_POST pour récupérer les données envoyées
        Les deux font la même chose, mais get rend les données visibles dans l'url
      
      enctype="multipart/form-data" : permet de gérer l'insertion de fichiers
    -->
    <form action="" method="post" enctype="multipart/form-data">
      <!-----------------
      ** TITRE DU FILM **
      ------------------->
      <div class="form-group">
        <label for="<?= INPUT_TITLE ?>">Nom du film</label>
        <input type="text"
               class="form-control"
               name="<?= INPUT_TITLE ?>"
               id="<?= INPUT_TITLE ?>"
            <?php if(!empty($movieToUpdate[MOVIE_TITLE_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_TITLE_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>

      <!------------------
      ** RESUME DU FILM **
      -------------------->
      <div class="form-group">
        <label for="<?= INPUT_SUMMARY ?>">Résumé</label>
        <input type="text"
               class="form-control"
               name="<?= INPUT_SUMMARY ?>"
               id="<?= INPUT_SUMMARY ?>"
            <?php if(!empty($movieToUpdate[MOVIE_SUMMARY_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_SUMMARY_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>

      <!-----------------
      ** ANNEE DU FILM **
      ------------------->
      <div class="form-group">
        <label for="<?= INPUT_YEAR ?>">Année</label>
        <input type="number"
               min="1960"
               class="form-control"
               name="<?= INPUT_YEAR ?>"
               id="<?= INPUT_YEAR ?>"
            <?php if(!empty($movieToUpdate[MOVIE_YEAR_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_YEAR_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>

      <!-----------------
      ** DUREE DU FILM **
      ------------------->
      <div class="form-group">
        <label for="<?= INPUT_TIME ?>">Durée du film</label>
        <input type="time"
               class="form-control"
               name="<?= INPUT_TIME ?>"
               id="<?= INPUT_TIME ?>"
            <?php if(!empty($movieToUpdate[MOVIE_TIME_KEYNAME])) { ?>
               value="<?= htmlspecialchars(substr($movieToUpdate[MOVIE_TIME_KEYNAME], 0, 5)) ?>"
            <?php } ?>
        >
      </div>

      <!-------------------
      ** AFFICHE DU FILM **
      --------------------->
      <div class="form-group">
        <label for="<?= INPUT_PICTURE ?>">Affiche du film</label>
        <?php if(!empty($movieToUpdate[MOVIE_PICTURE_KEYNAME])) { ?>
            <img style="width: 125px; height: 200px;"
                 class="card-img-top"
                 src="<?= PICTURES_FOLDER_PATH . htmlspecialchars($movieToUpdate[MOVIE_PICTURE_KEYNAME]) ?>"
                 alt="<?= htmlspecialchars($movieToUpdate[MOVIE_TITLE_KEYNAME]) ?>"
            >
            <div class="form-field">
              <input type="checkbox" id="<?= INPUT_DELETE_PICTURE ?>" name="<?= INPUT_DELETE_PICTURE ?>" class="check" />
              <label for="<?= INPUT_DELETE_PICTURE ?>">Supprimer l'affiche</label>
            </div>
        <?php } ?>
        <input type="file"
               class="form-control"
               name="<?= INPUT_PICTURE ?>"
               id="<?= INPUT_PICTURE ?>"
        >
      </div>

      <!-------------------------
      ** BANDE ANNONCE DU FILM **
      --------------------------->
      <div class="form-group">
        <label for="<?= INPUT_TRAILER ?>">Bande annonce</label>
        <input type="text"
               class="form-control"
               name="<?= INPUT_TRAILER ?>"
               id="<?= INPUT_TRAILER ?>"
            <?php if(!empty($movieToUpdate[MOVIE_TRAILER_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_TRAILER_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>

      <!---------------------
      ** CATEGORIE DU FILM **
      ----------------------->
      <div class="form-group">
        <label for="<?= INPUT_CATEGORY ?>">Catégorie</label>
        <select class="form-control" name="<?= INPUT_CATEGORY ?>" id="<?= INPUT_CATEGORY ?>">
          <?php 
          $categoryId = 0;
          if(!empty($movieToUpdate[MOVIE_CATEGORY_KEYNAME])) {
            $categoryId = $movieToUpdate[MOVIE_CATEGORY_KEYNAME];

            // Si la catégorie du film est archivée
            if ($movieToUpdate[CATEGORY_IS_ARCHIVED_KEYNAME] === 1) { ?>
                <option value="<?= $movieToUpdate[CATEGORY_ID_KEYNAME] ?>" selected>
                  <?= htmlspecialchars($movieToUpdate[CATEGORY_NAME_KEYNAME]) ?>
                </option>
            <?php 
            }
          }

          if(isset($categories)) {
            foreach($categories as $category) { ?>            
              <option value="<?= $category[CATEGORY_ID_KEYNAME] ?>"
                <?php
                if ($category[CATEGORY_ID_KEYNAME] === $categoryId) { ?>
                  selected
                <?php } ?>
              >
                <?= htmlspecialchars($category[CATEGORY_NAME_KEYNAME]) ?>
              </option>
          <?php
            }
          } 
          ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary" name="<?= $btnName ?>"><?= $btnText ?></button>
    </form>

  </main>
<?php
  require_once "footer.php";
?>