<?php
  const AGE_LIMITE = 14;
  $age = 10;
  $etudiant = false;
  $jour = "mercredi";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TP3</title>
</head>
<body>
  <?php
    if ($age < AGE_LIMITE) {
      $tarif = "Moins de 14 ans";
      $prix = 6;
    } elseif ($jour === "mercredi") {
      $tarif = "Tarif du mercredi";
      $prix = 7;
    } elseif ($etudiant) {
      $tarif = "Étudiant";
      $prix = 8;
    } else {
      $tarif = "Plein tarif";
      $prix = 11.5;
    }

    $message = match($jour) {
      "mercredi" => "7 € dès 14 ans",
      "samedi", "dimanche" => "Pensez à réserver",
      default => "Bonne séance"
    };

    if ($tarif === "Étudiant") {
      //$message = $message . ". Pensez à votre carte étudiante";
      $message = "$message. Pensez à votre carte étudiante";
    }

    echo "Tarif : $tarif<br>Prix : $prix<br>$message."
  ?>
</body>
</html>