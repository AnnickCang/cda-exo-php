<?php
// Variables, fonctions, ...

//Variables (typage dynamique)
$prenom = "prénom";

// Fonctions
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

  <?php
    // un commentaire sur une ligne
    /* 
    Commentaires sur plusieurs lignes
    */
    echo "<h1>Hello world normal</h1>";
  ?>

  <?=
    "<h1>Hello world raccourci</h1>";
  ?>

  <?= $prenom ?>
  <?= date("d/m/Y") ?>
  <?= "<br><br>" ?>

  <?php
    $message = "Bonjour, je m'appelle " . $_GET["prenom"] . " " . $_GET["nom"];
    $message = $message . ", j'ai " . $_GET["age"] . " ans";
    $message = $message . ", je vis à " . $_GET["ville"];
    $message = $message . " et je suis " . $_GET["job"] . ".";
    echo $message;
    $test = is_numeric(12.5);
    var_dump($test);
    echo "<br> TEST = '" . $test . "'";

    echo "<br><br>";
    $tab1 = ['c', 'd', 'a', 5];
    var_dump($tab1);
    sort($tab1);
    var_dump($tab1);
  ?>

</body>
</html>