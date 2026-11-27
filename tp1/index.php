<?php
  $dateDuJour = date("d/m");

  $html = "<p>Nous sommes le $dateDuJour</p>";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TP1</title>
  <style>
    #footer {
      border: 1px solid green;
      
    }
  </style>
</head>
<body>
  <h1>La page du jour</h1>
  <?php
    echo "<p>Bienvenue sur cette superbe page d'apprentissage.</p>";
  ?>
  <?= "<p>Nous sommes le <strong>" . date("d/m") . "</strong></p>" ?>
  <?= "<p>Nous sommes le $dateDuJour</p>" ?>
  <?= '<p>Nous sommes le $dateDuJour</p>' ?>
  <?= $html ?>
  <?php
    var_dump(date("d/m"));
  ?>
  <footer id="footer">
    <?= date("Y") ?>
  </footer>
</body>
</html>