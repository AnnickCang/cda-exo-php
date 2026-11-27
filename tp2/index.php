<?php
  const CONSOMMATION = 6.5;

  $depart = "Paris";
  $arrivee = "Lyon";
  $distance = 465;
  $prixDuLitre = 1.79;
  $peage = 37.60;
  $passagers = 2;

  $carburant = number_format(CONSOMMATION * $distance / 100 * $prixDuLitre, 2);
  $montantTotal = number_format($carburant + $peage, 2);
  $montantParPassager = number_format($montantTotal / $passagers, 2);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TP2</title>
</head>
<body>
  <?php
    echo "<h1>$depart - $arrivee</h1>";
    echo "<p>";
    echo "Distance : $distance<br>";
    echo "Montant carburant : $carburant €<br>";
    echo "Montant péage : $peage<br>";
    echo "Montant total : $montantTotal €<br>";
    echo "Nombre de passages : $passagers<br>";
    echo "Total par passager : $montantParPassager €";
    echo "</p>";
  ?>
</body>
</html>