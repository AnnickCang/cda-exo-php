<?php
  // On peut utiliser $this car comme ce partial sera inclus à l'intérieur des classes controller, on aura accès à toutes les propriétés et méthodes de la classe
  if ($this->msgError) { ?>
    <div class="alert alert-danger" role="alert">
      <?= $this->msgError ?>
    </div>
  <?php 
  }

  if ($this->msgSuccess) { ?>
    <div class="alert alert-success" role="alert">
      <?= $this->msgSuccess ?>
    </div>
  <?php 
  }
?>