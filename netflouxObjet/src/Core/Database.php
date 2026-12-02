<?php
declare(strict_types=1);

/*
Cette classe va vérifier si une connexion existe déjà et la renvoyer, sinon la créer
Le fait d'utiliser le mot clé "static" :
  - on ne peut pas faire de new sur cette classe, donc on ne peut pas créer d'objet de classe Database (la classe se crée elle-même un objet unique qu'elle va gérer elle-même)
  - les propriétés static de cette classe ne seront "instanciées" qu'une seule fois
*/
class Database
{

    // static : la propriété n'appartiendra plus à l'objet instancié mais à la classe de l'objet
    private static PDO|null $pdo = null;

    public static function getConnexion(): PDO
    {
        // self:: comme $this mais pour une classe
        if (self::$pdo === null) {

            $config = self::loadConfig();

            try {
                self::$pdo = new PDO(
                    'mysql:host='. $config['host'] .';dbname=' . $config['dbname'],
                    $config['user'],
                    $config['password'],
                    [
                       PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                       PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (PDOException $e) {
                // die : on arrête le script car il y a eu une erreur (contrairement à exit() qui est un arrêt voulu)
                die('Echec connexion BDD : ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    private static function loadConfig(): array
    {
        // __DIR__ : dossier courant
        $configFile = __DIR__ . '/../../config/database.php';

        if (!is_file($configFile)) {
            die('Configuration manquante : Copiez config/database.exemple.php en config/database.php et renseignez vos informations de connexion.');
        }

        return require $configFile;
    }
}

?>