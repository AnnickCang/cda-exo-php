<?php
declare(strict_types=1);

/*
abstract : cette classe ne pourra pas être créée (pas de new possible avec cette classe)

Création d'une classe parent qui regroupera toutes les fonctionnalités communes aux classes enfants qui en hériteront 
*/
abstract class Model
{

    // protected : la variable n'est pas accessible depuis l'extérieur mais elle l'est pour les enfants
    protected PDO $pdo;
    protected string $table;

    public function __construct()
    {
        $this->pdo = Database::getConnexion();
    }

    public function getAll(): array|false|null
    {
        try {

            $request = $this->pdo->query('SELECT * FROM ' . $this->table);
            return $request->fetchAll();

        } catch (PDOException $e) {

            return null;

        }
    }
} 

?>