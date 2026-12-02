<?php
require_once "common-const.php";
?>

<header>
  <!-- Cette barre de navigation vient d'un modèle de NavBar de BootStrap -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <a class="navbar-brand" href="#">Navbar</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="add.php">Ajouter</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="list.php">Liste</a>
          </li>

          <!-- Gestion des catégories uniquement pour les admin -->
          <?php if(isset($_SESSION[SESSION_USER])) {
                    if ($_SESSION[SESSION_USER][GP_USER_IS_ADMIN] === 1) { ?>
                        <li class="nav-item">
                          <a class="nav-link" href="category.php">Catégories</a>
                        </li>
          <?php
                    }
                }
          ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Compte
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <!-- Si une session existe pour un utilisateur, on affiche le menu déconnexion
               sinon on affiche les menus connexion et créer un compte
              -->
              <?php if(!isset($_SESSION[SESSION_USER])) { ?>
                <a class="dropdown-item" href="signin.php">Connexion</a>
                <a class="dropdown-item" href="signup.php">Création de compte</a>
              <?php } else { ?>
                <a class="dropdown-item" href="index.php?logout=true">Déconnexion</a>
              <?php } ?>
            </div>
          </li>
          <!-- Affichage du pseudo seulement pour un utilisateur connecté -->
          <?php if(isset($_SESSION[SESSION_USER])) { ?>
            <li class="nav-item">
              <a class="nav-link disabled" href="#"><?= htmlspecialchars($_SESSION[SESSION_USER][GP_USER_PSEUDO]) ?></a>
            </li>
          <?php } ?>
        </ul>
        <form class="form-inline my-2 my-lg-0">
          <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>
      </div>
    </nav>
  </header>