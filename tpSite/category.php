<?php
require_once "head.php";
require_once "header.php";

const MSG_ERR_CATEGORIES = "Impossible d'afficher les catégories.";
const MSG_NO_CATEGORIES = "Aucune catégorie enregistrée.";
const MSG_CATEGORY_ALREADY_EXISTS = "Cette catégorie existe déjà.";
const MSG_ERR_ADD_CATEGORY = "Une erreur est survenue lors de l'ajout d'une catégorie.";
const MSG_ERR_EDIT_CATEGORY = "Une erreur est survenue lors de l'édition de la catégorie.";
const MSG_ERR_UPDATE_CATEGORY = "Une erreur est survenue lors de la modification de la catégorie.";
const MSG_CATEGORY_NAME_EMPTY = "Le champ catégorie est vide.";

const MSG_CATEGORY_ADDED = "Catégorie ajoutée avec succès.";
const MSG_CATEGORY_UPDATED = "Catégorie modifiée avec succès.";
const MSG_CATEGORY_ACTIVATED = "Catégorie activée avec succès.";
const MSG_CATEGORY_ARCHIVED = "Catégorie archivée avec succès.";

const ACTIVE = "active";
const ARCHIVED = "archivée";
const ACTIVATE = "Activer";
const ARCHIVE = "Archiver";

enum TypeAction: int {
    case AddCategory = 1;
    case UpdateCategoryName = 2;
    case ActivateCategory = 3;
    case ArchiveCategory = 4;
}

if (!isset($_SESSION[SESSION_USER])) {
  header(LOCATION_INDEX);
  exit;
}

if ($_SESSION[SESSION_USER][GP_USER_IS_ADMIN] === 0) {
  header(LOCATION_INDEX);
  exit;
}

$isUpdate = false;

// AJOUT D'UNE CATEGORIE
if (isset($_POST[GP_ADD_CATEGORY])) {
  
    try {

        if ($_POST[GP_CATEGORY]) {

            $request = $db->prepare('SELECT * FROM category WHERE category_name = ?');
            $request->execute([$_POST[GP_CATEGORY]]);
            $categoryExists = $request->fetch();

            if ($categoryExists) {
              $alertError = MSG_CATEGORY_ALREADY_EXISTS;
            } else {
              
              $request = $db->prepare('INSERT INTO category (category_name, category_is_archived) VALUES (?, ?)');
              $request->execute([$_POST[GP_CATEGORY], 0]);

              // Rechargement de la page pour vider $_POST et $_GET
              header(LOCATION_CATEGORY. "?" . GP_CATEGORY_ACTION . "=" . TypeAction::AddCategory->value);
              exit;

            }
        } else {
          $alertError = MSG_CATEGORY_NAME_EMPTY;
        }

    } catch(PDOException $e) {

        echo ERR_START_MSG . $e->getMessage();
        $alertError = MSG_ERR_ADD_CATEGORY;

    }

}

// MODIFICATION DU NOM D'UNE CATEGORIE
if (isset($_GET[GP_EDIT_CATEGORY])) {
  
    $isUpdate = true;

    try {

          $request = $db->prepare('SELECT * FROM category WHERE category_id = ?');
          $request->execute([$_GET[GP_EDIT_CATEGORY]]);
          $category = $request->fetch();

          if ($category) {
              $categoryEdited = $category[CATEGORY_NAME_KEYNAME];
          }

    } catch(PDOException $e) {

          echo ERR_START_MSG . $e->getMessage();
          $alertError = MSG_ERR_EDIT_CATEGORY;

    }

    // CATEGORIE MODIFIEE
    if (isset($_POST[GP_UPDATE_CATEGORY])) {
      
        try {

            $request = $db->prepare('UPDATE category SET category_name = ? WHERE category_id = ?');
            $request->execute([$_POST[GP_CATEGORY], $_GET[GP_EDIT_CATEGORY]]);

            // Rechargement de la page pour vider $_POST et $_GET
            header(LOCATION_CATEGORY. "?" . GP_CATEGORY_ACTION . "=" . TypeAction::UpdateCategoryName->value);
            exit;

        } catch(PDOException $e) {

            echo ERR_START_MSG . $e->getMessage();
            $alertError = MSG_ERR_UPDATE_CATEGORY;

        }
      
    }

    // ANNULATION DE LA MODIFICATION
    if (isset($_POST[GP_CANCEL_UPDATE])) {
        header(LOCATION_CATEGORY);
        exit;
    }

}

// ACTIVER OU ARCHIVER UNE CATEGORIE
if (isset($_POST[GP_ARCHIVE])) {
  
    try {

        $request=$db->prepare('SELECT * FROM category WHERE category_id = ?');
        $request->execute([$_POST[GP_ARCHIVE]]);
        $category = $request->fetch();

        $action = 0;

        if ($category) {

            $isArchived = $category[CATEGORY_IS_ARCHIVED_KEYNAME] === 0 ? 1 : 0;

            $request = $db->prepare('UPDATE category SET category_is_archived = ? WHERE category_id = ?');
            $request->execute([$isArchived, $_POST[GP_ARCHIVE]]);

            $action = $isArchived === 1 ? TypeAction::ArchiveCategory->value : TypeAction::ActivateCategory->value;
        }

        // Rechargement de la page pour vider $_POST et $_GET
        header(LOCATION_CATEGORY . "?" . GP_CATEGORY_ACTION . "=" . $action);
        exit;

    } catch(PDOException $e) {

        echo ERR_START_MSG . $e->getMessage();
        $alertError = MSG_ERR_UPDATE_CATEGORY;

    }

}

// Message de succès à afficher selon l'action effectuée
if (isset($_GET[GP_CATEGORY_ACTION])) {

    $message = match($_GET[GP_CATEGORY_ACTION]) {
        strval(TypeAction::AddCategory->value)         => MSG_CATEGORY_ADDED,
        strval(TypeAction::UpdateCategoryName->value)  => MSG_CATEGORY_UPDATED,
        strval(TypeAction::ActivateCategory->value)    => MSG_CATEGORY_ACTIVATED,
        strval(TypeAction::ArchiveCategory->value)     => MSG_CATEGORY_ARCHIVED,
        default                                        => ""
    };

    $alertSuccess = $message;

}

try {

    $request = $db->prepare('SELECT * FROM category');
    $request->execute();
    $categories = $request->fetchAll();

    if (!$categories) {

        $alertError = MSG_NO_CATEGORIES;

    }

} catch(PDOException $e) {

    echo ERR_START_MSG . $e->getMessage();
    $alertError = MSG_ERR_CATEGORIES;
}

require_once "alert.php";
?>
  <main class="container">
    <h1>Catégories de films</h1>

    <form action="" method="post" style="margin-bottom: 20px;">
      <div class="form-group">
        <!-- MODIFIER UNE CATEGORIE -->
        <?php if ($isUpdate) { ?>
          <label for="<?= GP_CATEGORY ?>">Modifier la catégorie</label>
          <input type="text"
                class="form-control"
                name="<?= GP_CATEGORY ?>"
                id="<?= GP_CATEGORY ?>"
                <?php if (isset($categoryEdited)) { ?>
                    value="<?= htmlspecialchars($categoryEdited) ?>"
                <?php } ?>
                style="margin-bottom: 10px;"
          >
          <button type="submit" class="btn btn-primary" name="<?= GP_UPDATE_CATEGORY ?>">Modifier</button>
          <button type="submit" class="btn btn-danger" name="<?= GP_CANCEL_UPDATE ?>">Annuler</button>

        <!-- AJOUTER UNE CATEGORIE OU ANNULER LA MODIFICATION D'UNE CATEGORIE-->
        <?php } else { ?>
          <label for="<?= GP_CATEGORY ?>">Nouvelle catégorie</label>
          <input type="text"
                class="form-control"
                name="<?= GP_CATEGORY ?>"
                id="<?= GP_CATEGORY ?>"
                style="margin-bottom: 10px;"
          >
          <button type="submit" class="btn btn-primary" name="<?= GP_ADD_CATEGORY ?>">Ajouter</button>
        <?php } ?>
      </div>
    </form>

    <h2>Liste des catégories</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th scope="col">Catégorie</th>
          <th scope="col">Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        
        if (isset($categories) && $categories) {
            foreach($categories as $category) { ?>
                <tr>
                <td>
                    <a style="font-size: 10px;" href="category.php?<?= GP_EDIT_CATEGORY ?>=<?= htmlspecialchars($category[CATEGORY_ID_KEYNAME]) ?>">Modifier</a>
                    <?= htmlspecialchars($category[CATEGORY_NAME_KEYNAME]) ?>
                </td>

                <?php 
                    $status = $category[CATEGORY_IS_ARCHIVED_KEYNAME] === 0 ? ACTIVE : ARCHIVED;
                    $action = $status === ACTIVE ? ARCHIVE : ACTIVATE;
                    $btnStyle = $action === ACTIVATE ? "btn-primary" : "btn-secondary";
                ?>
                <td>
                    <div style="display: flex; justify-content: space-between;">
                        <span><?= $status ?></span>
                        <form action="" method="post" style="display: inline-block;">
                            <button type="submit" class="btn <?= $btnStyle ?>" name="<?= GP_ARCHIVE ?>" value="<?= $category[CATEGORY_ID_KEYNAME] ?>" style="width: 100px;">
                                <?= $action ?>
                            </button>
                        </form>
                    </div>
                </td>
                </tr>
        <?php 
            } 
        }
        ?>
      </tbody>
    </table>

  </main>
<?php
require_once "footer.php";
?>