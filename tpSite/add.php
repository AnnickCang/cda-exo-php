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

const MSG_ADDED = " a été ajouté";

const BTN_ADD_MOVIE = 'btn-add';
const BTN_UPDATE_MOVIE = 'btn-update';

function checkFieldsOk() {
    if (empty($_POST['title']) ||
          empty($_POST['summary']) ||
          empty($_POST['year']) ||
          empty($_POST['time']) ||
          empty($_POST['trailer']) ||
          empty($_POST['category'])
        ) {
          return false;
        }
    return true;
}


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

    if (isset($_POST[BTN_UPDATE_MOVIE])) {
      var_dump("Modif : clic sur bouton enregistrer");

        // Enregistrement des modifications apportées


    } else {
      var_dump("Modif : on vient d'arriver");
        // Affichage des informations sur le film à modifier
        try {

            $request = $db->prepare('SELECT * FROM movie INNER JOIN category ON id_category = category_id WHERE movie_id = ?');
            $request->execute([$_GET[GP_IS_EDIT]]);
            $movieToUpdate = $request->fetch();

            if (!$movieToUpdate) {
                $alertError = MSG_ERR_GET_MOVIE_INFO;
            }

        } catch (PDOException $e) {
            
            echo ERR_START_MSG . $e->getMessage();
            $alertError = MSG_ERR_GET_MOVIE_INFO;

        }
    }


} else {
    // AJOUT D'UN FILM

    $pageTitle = "Ajouter un film";
    $btnText = "Enregistrer";
    $btnName = BTN_ADD_MOVIE;

    // isset() vérifie l'existence d'un élément
    if (isset($_POST['title'])) {
      if (!checkFieldsOk()) {

        $alertError = MSG_FILL_ALL;

      } else {

        $title = $_POST['title'];
        $summary = $_POST['summary'];
        $year = $_POST['year'];
        $time = $_POST['time'];
        $trailer = $_POST['trailer'];
        $category = $_POST['category'];

        // Requête SQL pour enregistrer le film
        try {
            /* L'affiche du film sera enregistré dans le sous dossier public/picture
            On vérifie que ce fichier n'existe pas et satisfait aux contraintes demandées
            avant de l'enregistrer dans ce sous dossier
            */
            $file = null;

            // $_FILES[valeur du name dans l'input][clés gérées par $_FILES]
            // var_dump($_FILES) permet de connaître toutes ses clés
            if (!empty($_FILES['picture']['name'])) {
              // Récupération de l'extension du fichier image
              $imageFileType = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));
              $targetDir = PICTURES_FOLDER_PATH;
              $fileName = bin2hex(random_bytes(4) . '.' . $imageFileType);
              $targetFile = $targetDir . $fileName;

              // Succession de vérifications sur le fichier
              if ($_FILES['picture']['error'] !== UPLOAD_ERR_OK) {
                  $alertError = MSG_ERR_UPLOAD_PICTURE;

              } elseif ($_FILES['picture']['size'] > FILE_SIZE_MAX) {
                  $alertError = MSG_ERR_FILE_SIZE;

              } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png'], true)) {
                  $alertError = MSG_ERR_FILE_EXT_ALLOWED;

              } elseif (getimagesize($_FILES['picture']['tmp_name']) === false) {
                  $alertError = MSG_ERR_FILE_NOT_A_PICTURE;

              } elseif (file_exists($targetFile)) {
                  $alertError = MSG_ERR_FILE_ALREADY_EXISTS;

              } elseif (move_uploaded_file($_FILES['picture']['tmp_name'], $targetFile)) {
                $file = $fileName;

              } else {
                  $alertError = MSG_ERR_UPLOAD_PICTURE;
              }
            }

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

try {

    // Pas besoin de terminer la requête SQL par un ;
    $request = $db->query('SELECT * FROM category WHERE category_is_archived = 0');
    $categories = $request->fetchAll(); 
    
    // fetchAll() retourne un tableau à 2 dimensions, pour récupérer plusieurs lignes ou si on ne sait pas combien de lignes sera renvoyées
    // Sinon on utilise fetch() si on ne récupère qu'une seule ligne (avec un WHERE notamment)

} catch (PDOException $e) {

    echo ERR_START_MSG . $e->getMessage();
    $alertError = MSG_ERR_CANT_GET_CATEGORIES;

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
      <div class="form-group">
        <label for="title">Nom du film</label>
        <input type="text"
               class="form-control"
               name="title"
               id="title"
            <?php if(!empty($movieToUpdate[MOVIE_TITLE_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_TITLE_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>
      <div class="form-group">
        <label for="summary">Résumé</label>
        <input type="text"
               class="form-control"
               name="summary"
               id="summary"
            <?php if(!empty($movieToUpdate[MOVIE_SUMMARY_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_SUMMARY_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>
      <div class="form-group">
        <label for="year">Année</label>
        <input type="number"
               min="1980"
               class="form-control"
               name="year"
               id="year"
            <?php if(!empty($movieToUpdate[MOVIE_YEAR_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_YEAR_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>
      <div class="form-group">
        <label for="time">Durée du film</label>
        <input type="time"
               class="form-control"
               name="time"
               id="time"
            <?php if(!empty($movieToUpdate[MOVIE_TIME_KEYNAME])) { ?>
               value="<?= htmlspecialchars(substr($movieToUpdate[MOVIE_TIME_KEYNAME], 0, 5)) ?>"
            <?php } ?>
        >
      </div>
      <div class="form-group">
        <label for="picture">Affiche du film</label>
        <?php if(!empty($movieToUpdate[MOVIE_PICTURE_KEYNAME])) { ?>
            <img style="width: 125px; height: 200px;" class="card-img-top" src="<?= PICTURES_FOLDER_PATH . htmlspecialchars($movieToUpdate[MOVIE_PICTURE_KEYNAME]) ?>" alt="<?= htmlspecialchars($movieToUpdate[MOVIE_TITLE_KEYNAME]) ?>">
        <?php } ?>
        <input type="file"
               class="form-control"
               name="picture"
               id="picture"
        >
      </div>
      <div class="form-group">
        <label for="trailer">Bande annonce</label>
        <input type="text"
               class="form-control"
               name="trailer"
               id="trailer"
            <?php if(!empty($movieToUpdate[MOVIE_TRAILER_KEYNAME])) { ?>
               value="<?= htmlspecialchars($movieToUpdate[MOVIE_TRAILER_KEYNAME]) ?>"
            <?php } ?>
        >
      </div>

      <div class="form-group">
        <label for="category">Catégorie</label>
        <select class="form-control" name="category" id="category">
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
          foreach($categories as $category) { ?>            
            <option value="<?= $category[CATEGORY_ID_KEYNAME] ?>"
              <?php
              if ($category[CATEGORY_ID_KEYNAME] === $categoryId) { ?>
                selected
              <?php } ?>
            >
              <?= htmlspecialchars($category[CATEGORY_NAME_KEYNAME]) ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary" name="<?= $btnName ?>"><?= $btnText ?></button>
    </form>
    
    <?php
      require_once "alert.php";
    ?>

  </main>
<?php
  require_once "footer.php";
?>