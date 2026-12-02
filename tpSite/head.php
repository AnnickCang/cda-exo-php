<?php
  // Pour créer un identifiant de session pour l'utilisateur (ou le récupérer s'il en a déjà un)
  session_start();

  // Toujours tester la déconnexion afin de vider le tableau de session et détruire la session
  if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
  }

  $alertError = null;
  $alertSuccess = null;

  try {

    $db = new PDO('mysql:host=localhost;dbname=netfloux;charset=utf8', 'root', '',
      [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      ]
    );

  } catch (PDOException $e) {

    echo 'Erreur : ' . $e->getMessage();

  }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetFloux</title>
    <!-- Lien pour télécharger BootStrap et s'en servir pour utiliser les paramètres CSS prédéfinis -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  </head>
  <body>