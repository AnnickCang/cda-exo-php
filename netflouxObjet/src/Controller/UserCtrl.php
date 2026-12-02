<?php
  declare(strict_types=1);

  /*
  Ce controller implémente l'interface ControllerInterface dans lequel sont définies toutes les
  méthodes obligatoires (et non modifiables) : cette classe doit obligatoirement avoir les méthodes
  définies dans l'interface
  */
  class UserCtrl implements ControllerInterface
  {
    private string|null $msgError = null;
    private string|null $msgSuccess = null;
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function manage(): void
    {
        $action = filter_input(INPUT_GET, 'action');
        if ($action === 'signin')
        {

            $this->showSignIn();

        } elseif ($action === 'signup') {
          
            $this->showSignUp();

        } elseif ($action === 'adduser') {

            $this->signUp();

        } elseif ($action === 'login') {

            $this->signIn();

        } else if ($action === 'logout') {

            $this->logOut();

        } else {

            header('Location: index.php');
            exit();

        }
    }

    private function showSignIn(): void
    {
        require_once 'src/view/signIn.php';
    }

    private function showSignUp(): void
    {
        require_once 'src/view/signUp.php';
    }

    private function signUp(): void
    {
        $email    = filter_input(INPUT_POST, 'email');
        $password = filter_input(INPUT_POST, 'password');
        $pseudo   = filter_input(INPUT_POST, 'pseudo');

        // is_string() vérifie que la variable existe et est bien un string
        $email    = is_string($email)     ? trim($email)  : '';
        $pseudo   = is_string($pseudo)    ? trim($pseudo) : '';
        $password = is_string($password)  ? $password     : '';

        if (empty($email) || empty($pseudo) || empty($password)) {
            $this->msgError = 'Veuillez renseigner tous les champs.';
        } else {

            $userEmail = $this->userModel->getUserByEmail($email);
            $userPseudo = $this->userModel->getUserByPseudo($pseudo);

            if ($userEmail === null || $userPseudo === null) {

                $this->msgError = "Impossible de vérifier votre compte.";

            } else if ($userEmail || $userPseudo) {

                $this->msgError = "Un utilisateur existe déjà avec ce pseudo ou cet email.";
                
            } else {

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $userId = $this->userModel->addUser($email, $passwordHash, $pseudo);

                // Enregistrer les infos dans la session seulement si la création du compte a réussi
                if ($userId !== false) {

                    $_SESSION['user'] = [
                        'id'        => $userId,
                        'pseudo'    => $pseudo,
                        'is_admin'  => false
                    ];

                    header('Location: index.php?page=movie&action=list');
                    exit();
                }
                
                $this->msgError = "Impossible d'ajouter l'utilisateur.";
            }
        }

        require_once 'src/view/signUp.php';
    }

    private function signIn(): void
    {

        $email = filter_input(INPUT_POST, 'email');
        $password = filter_input(INPUT_POST, 'password');

        $email = is_string($email) ? trim($email) : '';
        $password = is_string($password) ? $password : '';

        if (empty($email) || empty($password)) {
            $this->msgError = "Veuillez renseigner tous les champs.";
        } else {
            $user = $this->userModel->getUserByEmail($email);

            if ($user === null) {

                // Ce cas est lié à un pb de récupération de données (erreur système)
                $this->msgError = "Impossible de vérifier votre compte.";

            } else if (!$user || !(password_verify($password, $user['user_password']))) {

                // Ce cas est lié à un pb utilisateur (différent du 1er if)
                $this->msgError = "Email ou mot de passe incorrect.";

            } else {

                $_SESSION['user'] = [
                    'id'        => $user['user_id'],
                    'pseudo'    => $user['user_pseudo'],
                    'is_admin'  => $user['user_is_admin']
                ];

                header('Location: index.php?page=movie&action=list');
                exit();
            }
        }

        //require_once 'src/view/signIn.php'; // l'une ou l'autre
        $this->showSignIn();

    }

    private function logOut(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->showSignIn();
    }
  }
  
?>