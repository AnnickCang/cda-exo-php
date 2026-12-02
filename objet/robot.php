<?php

  class Robot
  {

    // Propriétés
    // public : on peut interagir avec depuis l'extérieur
    // private : accessible seulement depuis la classe
    private string $nom;
    private $taille;
    private $couleur;

    // Méthodes par défaut (natives)
    // __construct() : s'exécute automatiquement au moment du new
    public function __construct(string $name, string $size, string $color)
    {
      $this->nom = $name;
      $this->taille = $size;
      $this->couleur = $color;
    }

    // getter et setter : méthodes pour récupérer et définir les attributs
    public function getNom()
    {
      return $this->nom;
    }

    public function setNom(string $nom)
    {
      $this->nom = $nom;
    }

    // Méthodes (fonctions)
    public function sayHello()
    {
      echo '<br>';
      echo 'Salut je suis un robot';
    }

    public function calc(float $nbr1, float $nbr2)
    {
      return $nbr1 + $nbr2;
    }

    /*
    $this : représente l'objet lui-même (l'objet qui appelle)
    */
    private function robotPresents()
    {
      echo "<p>Je suis un robot, mon nom est $this->nom</p>";
    }
  }

?>