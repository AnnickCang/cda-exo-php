<?php
  require_once "head.php";
  require_once "header.php";

  // Si l'utilisateur vient de se connecter, on le vérifie avec l'existence de son email
  if (isset($_POST[GP_EMAIL])) {
    // On récupère son email et son mdp pour vérifier qu'ils sont exacts
    $email = $_POST[GP_EMAIL];
    $password = $_POST[GP_PASSWORD];

    if (empty($email) || empty($password)) {
      $alertError = MSG_FILL_ALL;
    } else {
      try {
        
        $request = $db->prepare('SELECT * FROM user WHERE user_email = ?');
        $request->execute([$email]);
        $user = $request->fetch();

        // Vérifier que l'email et le mdp existent dans la bdd
        // La vérification du mot de passe se fait avec la fonction password_verify()
        if (!$user || !password_verify($password, $user[USER_PASSWORD_KEYNAME])) {
          $alertError = "Email ou mot de passe incorrect";
        } else {
          // Sauvegarde des données de session de l'utilisateur
          $_SESSION[SESSION_USER] = [
            GP_USER_ID        => $user[USER_ID_KEYNAME],
            GP_USER_PSEUDO    => $user[USER_PSEUDO_KEYNAME],
            GP_USER_IS_ADMIN  => $user[USER_IS_ADMIN]
          ];

          // Redirection vers la page index
          header(LOCATION_INDEX);
          exit;
        }

      } catch (PDOException $e) {
        echo ERR_START_MSG . $e->getMessage();
      }
    }
  }

  require_once "alert.php";
?>

<main class="container">
    <h1>Connexion</h1>

    <form action="" method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" name="email" id="email">
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" class="form-control" name="password" id="password">
        </div>

        <button type="submit" class="btn btn-primary">Se connecter</button>

    </form>

</main>


<?php
require_once 'footer.php';
?>