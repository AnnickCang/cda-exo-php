<?php
  $classe = [
    ["prenom" => "Jean", "nom" => "Dujardin", "note" => 14.5],
    ["prenom" => "Calvin", "nom" => "Klein", "note" => 12],
    ["prenom" => "Marylin", "nom" => "Monroe", "note" => 10],
    ["prenom" => "Charlie", "nom" => "Chaplin", "note" => 5.5],
    ["prenom" => "Mickael", "nom" => "Jackson", "note" => 7.5],
    ["prenom" => "Nina", "nom" => "Simone", "note" => 10.5],
    ["prenom" => "Tracy", "nom" => "Chapman", "note" => 18],
    ["prenom" => "Bob", "nom" => "Marley", "note" => 12],
    ["prenom" => "Sam", "nom" => "Cooke", "note" => 17.5],
  ];

  $totalNotes = 0;
  $nbAdmis = 0;
  $meilleureNote = 0;
  
  foreach ($classe as $eleve) {
    $totalNotes += $eleve["note"];
    if ($eleve["note"] >= 10) {
      $nbAdmis++;
    }
    if ($eleve["note"] > $meilleureNote) {
      $meilleureNote = $eleve["note"];
    }
  }

  $moyenne = $totalNotes / count($classe);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TP4</title>
  <style>
    table {
      border-spacing: 15px;
      border: 1px solid black;
    }
  </style>
</head>
<body>
  <?php
    echo "<table>";
    echo "<tr><th>Prénom</th><th>Nom</th><th>Note</th><th>Statut</th></tr>";
    foreach ($classe as $eleve) {
      echo "<tr>";
      echo "<td>" . $eleve["prenom"] . "</td>";
      echo "<td>" . $eleve["nom"] . "</td>";
      echo "<td>" . $eleve["note"] . "</td>";
      if ($eleve["note"] >= 10) {
        echo "<td>Admis</td>";
      } else {
        echo "<td>Non admis</td>";
      }
      echo "</tr>";
    }
    echo "</table>";

    echo "<p>";
    echo "Nombre d'admis : " . number_format($nbAdmis, 2, ",", " ") . "<br>";
    echo "Meilleure note : " . number_format($meilleureNote, 2, ",", " ") . "<br>";
    echo "Moyenne : " . number_format($moyenne, 2, ",", " ") ;
    echo "</p>";
  ?>
</body>
</html>