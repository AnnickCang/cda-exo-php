<?php
declare(strict_types=1);

/*
Lister les méthodes obligatoires des controllers
On peut également y mettre des constantes (mais pas les propriétés)
*/
interface ControllerInterface
{
    public function manage(): void;
}
?>