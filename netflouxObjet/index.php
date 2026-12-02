<?php
  // Typage fort à écrire sur TOUTES les pages (juste une ligne donc inutile de le mettre dans un partial)
  // Chaque type sera défini
  declare(strict_types=1);

  session_start(); // Juste une fois en mode objet, contrairement à la méthode procédurale  

  // Importer tous les fichiers ici une seule fois (contrairement à la méthode procédurale)
  // pour "tracer" les routes (car tous les Controller doivent passer ce fichier index)
  // ATTENTION : l'ordre d'importation des fichiers est important
  require_once 'src/Core/ControllerInterface.php';
  require_once 'src/Core/Database.php';
  require_once 'src/Core/Model.php';

  require_once 'src/Controller/CategoryCtrl.php';
  require_once 'src/Controller/MovieCtrl.php';
  require_once 'src/Controller/UserCtrl.php';

  require_once 'src/Model/CategoryModel.php';
  require_once 'src/Model/MovieModel.php';
  require_once 'src/Model/UserModel.php';

  require_once 'src/Service/OmdbService.php';

  // Récupération de la page à afficher
  // filter_input() comme $_GET, mais ne renverra pas d'erreur si la page n'existe pas
  $page = filter_input(INPUT_GET, 'page'); // valeurs possibles de $page : null, "", nomDeLaPage

  // Création du tableau de routes
  $route = [
    // index => classe de controller (syntaxe NomClasse::class pour signifier que route["movie"] fait référence à une classe)
    "movie" => MovieCtrl::class,
    "category" => CategoryCtrl::class,
    "user" => UserCtrl::class,
  ];

  // Trouver le bon Controller (trouver la correspondance entre $page et une valeur de $route[])
  $controller = null;
  foreach ($route as $routeValue => $className)
  /*
    A chaque tour de boucle :
    $routeValue : prend comme valeur la clé du tableau $route[]
    $className : prend comme valeur la valeur de $route[$routeValue], donc une classe, ce qui permet d'instancier facilement la classe dans $controller
  */
  {
    if ($page === $routeValue)
      {
        $controller = new $className();
        $controller->manage();
        break;
      }
  }

  if ($controller === null)
  {
    // Temporaire, mais le mieux est d'afficher une erreur 404 pour page non trouvée
    $controller = new MovieCtrl();
    $controller->manage();
  }
?>