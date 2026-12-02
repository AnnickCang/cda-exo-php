<?php

  require_once 'robot.php';

  // On instancie un nouvel objet Robot avec le new
  $robot1 = new Robot('R2D2', '100cm', 'rouge');

  $robot2 = new Robot('C-3PO', '90cm', 'noir');

  var_dump($robot1);
  echo '<br>';
  var_dump($robot2);

  $robot2->sayHello();
  $result = $robot1->calc(10, 20);
  echo "<p>$result</p>";
  
?>