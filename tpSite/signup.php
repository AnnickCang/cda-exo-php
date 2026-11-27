<?php
require_once "head.php";
require_once "header.php";

const PSWD_MIN_LENGTH = 8;

if (isset($_POST["pseudo"])) {

  $pseudo   = $_POST["pseudo"];
  $email    = $_POST["email"];
  $password = $_POST["password"];

  if (empty($pseudo) || empty($email) || empty($password)) {

    $alertError = "Merci de remplir tous les champs";

  } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {

    $alertError = "Merci de renseigner une adresse email valide";

  } elseif (mb_strlen($password) < PSWD_MIN_LENGTH) {
    
    $alertError = "Le mot de passe doit contenir au moins " . PSWD_MIN_LENGTH . " caractères";

  } else {
    
    try {
      $request = $db->prepare('SELECT * FROM user WHERE user_email = ? OR user_pseudo = ?');
      // ATTENTION : les paramètres pour le execute sont à passer dans un tableau
      $request->execute([$email, $pseudo]);
      $user = $request->fetch();

      if ($user) {
        $alertError = "Un compte existe déjà avec pseudo ou cet email";
      } else {
        // Génération d'un id alétoire (pour des questions de sécurité)
        $id = bin2hex(random_bytes(4)); // au final 8 caractères ; random_bytes -> 4 octets ; bin2hex : multiplie par 2 le résultat -> 8 octets

        // Hashage du mot de passe et c'est ce hash que l'on stocke dans la bdd
        $pswdHash = password_hash($password, PASSWORD_DEFAULT);

        // Préparation et exécution de la requête de création de compte
        $request = $db->prepare('INSERT INTO user (user_id,
                                                   user_pseudo,
                                                   user_email,
                                                   user_password)
                                  VALUES (?, ?, ?, ?)');
        $request->execute([$id, $pseudo, $email, $pswdHash]);

        // Màj des infos de l'utilisateur dans sa session (on crée la clé 'user' qui contiendra son id et son pseudo dans un tableau)
        $_SESSION[SESSION_USER] = [
          GP_USER_ID        => $id,
          GP_USER_PSEUDO    => $pseudo,
          GP_USER_IS_ADMIN  => 0
        ];

        // Redirection vers la page index avec la fonction header()
        header(LOCATION_INDEX);
        exit; // Le reste de la page n'a plus besoin d'être affichée
      }

    } catch (PDOException $e) {
      echo ERR_START_MSG . $e->getMessage();
      $alertError = "Une erreur est survenur lors de la création de compte";
    }
  }
}

require_once 'alert.php';
?>

<main class="container">
  <h1>Création de compte</h1>

  <form action="" method="post">

    <div class="form-group">
      <label for="pseudo">Pseudo</label>
      <input type="text" class="form-control" name="pseudo" id="pseudo">
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" class="form-control" name="email" id="email">
    </div>
    <div class="form-group">
      <label for="password">Mot de passe</label>
      <input type="password" class="form-control" name="password" id="password">
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>

  </form>
</main>

<?php
require_once "footer.php";
?>