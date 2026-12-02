<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>

<div class="container">
  <h1>Connexion</h1>

  <form action="index.php?page=user&action=login" method="post">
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

</div>

<?php
require_once 'src/view/partial/_footer.php';
?>