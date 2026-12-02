<?php
declare(strict_types=1);

/*
extends : hérite de la classe

Comme cette classe n'a pas de constructeur, elle utilisera le constructeur de son parent quand on fera un new UserModel
(si elle avait un constructeur, ce sera son constructeur qui sera utilisé, et pas celui de son parent)

UserModel hérite de tout ce que son parent Model contient, donc avec le $this, il aura accès aux propriétés et méthodes de son parent
*/
class UserModel extends Model
{

  // On surcharge la propriété $table du parent
  protected string $table = 'user';

  public function getUserByEmail(string $email): array|false|null
  {
      try {
          $request = $this->pdo->prepare('SELECT * FROM user WHERE user_email = ?');
          $request->execute([$email]);

          $result = $request->fetch();

          return $result;

      } catch (PDOException $e) {
          
          var_dump($e->getMessage());
          return null;

      }
  }

  public function getUserByPseudo(string $pseudo): array|false|null
  {
      try {
          $request = $this->pdo->prepare('SELECT * FROM user WHERE user_pseudo = ?');
          $request->execute([$pseudo]);

          $result = $request->fetch();

          return $result;

      } catch (PDOException $e) {
          
          var_dump($e->getMessage());
          return null;

      }
  }

  public function addUser(string $email, string $password, string $pseudo): string|false
  {
      try {

          $id = bin2hex(random_bytes(4));

          $request = $this->pdo->prepare('INSERT INTO user (user_id, user_email, user_password, user_pseudo) 
            VALUES (?, ?, ?, ?)');
          $request->execute([$id, $email, $password, $pseudo]);

          return $id;

      } catch (PDOException $e) {

          var_dump($e->getMessage());
          return false;
      }
  }
}
  
?>