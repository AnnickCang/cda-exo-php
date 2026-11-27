<?php
  if ($alertError) { ?>
    <div class="alert alert-danger" role="alert">
      <?= $alertError ?>
    </div>
  <?php 
  }

  if ($alertSuccess) { ?>
    <div class="alert alert-success" role="alert">
      <?= $alertSuccess ?>
    </div>
  <?php 
  }
?>