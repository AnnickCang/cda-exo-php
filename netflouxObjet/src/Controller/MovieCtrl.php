<?php
  declare(strict_types=1);
  
  class MovieCtrl implements ControllerInterface
  {
    private string|null $msgError = null;
    private string|null $msgSuccess = null;
    private MovieModel $movieModel;
    private array $movies = [];
    private array $movieDetails = [];
    private OmdbService $omdbService;
    private string $search = "";
    private array $searchResult = [];
    private CategoryModel $categoryModel;
    private array $categories = [];
    private array $omdbGenres = [
        'Action'    => 'Action',
        'Adventure' => 'Aventure',
        'Comedy'    => 'Comedie',
        'Drama'     => 'Drama',
        'Horror'    => 'Drame',
        'Romance'   => 'Romance',
        'Sci-Fi'    => 'SF',
        'Thriller'  => 'Thriller',
        'Western'   => 'Western',
        'Fantasy'   => 'Fantastique',
    ];

    public function __construct()
    {
        $this->movieModel = new MovieModel();
    }

    public function manage(): void
    {
        // Vérifier qu'un utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=user&action=signin');
            exit();
        }

        $action = filter_input(INPUT_GET, 'action');
        if ($action === 'list') {

            $this->showMoviesList();

        } else if ($action === 'addMovie') {

            $this->showAddMovie();

        } else if ($action === 'details') {

            $this->showMovieDetails();

        } else if ($action === 'delete') {

            $this->deleteMovie();

        } else if ($action === 'seen') {

            $this->markMovieAsSeen();

        } else if ($action === 'rank') {

            $this->rankMovie();

        } else if ($action === 'edit') {

            $this->editMovie();

        } else {

            // ?
            header('Location: index.php');
            exit();
        }
    }

    private function showMoviesList(): void
    {
        $movies = $this->movieModel->getAll();

        if ($movies === null) {
            $msg = "Impossible de charger la liste des films.";
            $this->msgError = $this->msgError === null ? $msg : $this->msgError . "<br>" . $msg;
        } else if ($movies === false) {
            $msg = "Aucun film trouvé.";
            $this->msgError = $this->msgError === null ? $msg : $this->msgError . "<br>"  . $msg;
        } else {
            $this->movies = $movies;
            $nbMovies = count($movies);
            $msg = "Il y a $nbMovies film" . ($nbMovies > 1 ? 's' : '');
            $this->msgSuccess = $this->msgSuccess === null ? $msg : $this->msgSuccess . "<br>"  . $msg;
        }

        require_once 'src/view/movieList.php';
    }

    private function showAddMovie(): void
    {
        // Ces classes sont instanciées ici car on n'en a pas besoin dans tous les cas (sinon elles seraient dans le constructeur)
        $this->omdbService = new OmdbService();
        $this->categoryModel = new CategoryModel();
        $categories = $this->categoryModel->getAll();

        if ($categories === null) {
            $this->msgError = "Impossible de récupérer les catégories.";
            $this->categories = []; // Précaution : on le vide au cas où une ancienne recherche a retourné quelque chose
        } else {
            $this->categories = $categories;
        }

        $imdbID = filter_input(INPUT_POST, 'imdbID');

        if (is_string($imdbID)) {
            $this->addMovieFromOmdb(trim($imdbID));
        }

        $this->searchOmdb();
        require_once 'src/view/addMovie.php';
    }

    private function addMovieFromOmdb(string $imdbID): void
    {
        $movie = $this->omdbService->getMovie($imdbID);

        if ($movie === null) {
            $this->msgError = "Ce film est introuvable sur OMDB.";
            return;
        }

        // Faire la correspondance entre nos catégories et celles d'IMDB
        $category = $this->findCategory($movie['genres']);

        $isAdded = $this->movieModel->addMovie(
                                                $movie['title'],
                                                $movie['summary'],
                                                $movie['year'],
                                                $movie['time'],
                                                $movie['picture'],
                                                $category['category_id'] ?? null
        );
        
        $title = $movie['title'];
        if ($isAdded) {
            $this->msgSuccess = "Le film '$title' a bien été ajouté.";
        } else {
            $this->msgError = "Le film '$title' n'a pas pu être ajouté.";
        }
    }

    private function findCategory(array $genres): array|null
    {
        foreach($genres as $genre) {
            $categoryName = $this->omdbGenres[$genre] ?? null;

            foreach($this->categories as $category) {
                if($category['category_name'] === $categoryName) {
                    return $category;
                }
            }
        }
        return null;
    }

    private function searchOmdb(): void
    {
        $search = filter_input(INPUT_GET, 'search');
        $this->search = is_string($search) ? trim($search) : "";

        if ($this->search === '') {
            // Pas de recherche effectuée (ou on vient juste d'arriver sur la page)
            return;
        }

        $this->searchResult = $this->omdbService->search($this->search);

        if (empty($this->searchResult)) {

            $this->msgError = "Aucun film trouvé pour $this->search.";

        }

    }

    private function showMovieDetails(string $optionnalMovieId = ""): void
    {
        if (!$optionnalMovieId) {
            $movieId = filter_input(INPUT_GET, 'id');
        } else {
            $movieId = $optionnalMovieId;
        }
        $movieId = is_string($movieId) ? trim($movieId) : '';

        $this->movieDetails = [];
        $this->movieDetails = $this->movieModel->getMovieDetails($movieId);

        if (!$this->movieDetails) {

            $msg = "Impossible de récupérer les détails du film.";
            $this->msgError = $this->msgError === null ? $msg : $this->msgError . $msg;

        }
            
        require_once 'src/view/movieDetails.php';
        
    }

    private function deleteMovie(): void
    {
        $movieId = filter_input(INPUT_POST, 'id');
        $movieId = is_string($movieId) ? trim($movieId) : '';

        $result = $this->movieModel->deleteMovie($movieId);

        if ($result === null) {
            $this->msgError = "Une erreur s'est produite lors de la suppression du film.";
        } else if (!$result) {
            $this->msgError = "Le film n'a pas été trouvé.";
        } else {
            $this->msgSuccess = "Le film a bien été supprimé.";
        }
        
        $this->showMoviesList();
    }

    private function markMovieAsSeen(): void
    {
        $movieId = filter_input(INPUT_POST, 'id');
        $movieId = is_string($movieId) ? trim($movieId) : '';

        $result = $this->movieModel->markMovieAsSeen($movieId);

        if ($result === null) {
            $this->msgError = "Une erreur est survenue lors du changement du statut 'Vu/Pas vu'.";
        } else if (!$result) {
            $this->msgError = "Impossible de modifier le statut 'Vu/Pas vu' car le film n'a pas été trouvé.";
        } else {
            $this->msgSuccess = "Le statut 'Vu/Pas vu' a été modifié";
        }

        $this->showMovieDetails($movieId);

    }

    private function rankMovie(): void
    {
        $movieId = filter_input(INPUT_POST, 'id');
        $movieId = is_string($movieId) ? trim($movieId) : '';

        $movieRank = filter_input(INPUT_POST, 'rank');

        $result = $this->movieModel->rankMovie($movieId, $movieRank);

    }

    private function editMovie(): void
    {
        $movieId = filter_input(INPUT_POST, 'id');
        $movieId = is_string($movieId) ? trim($movieId) : '';

        $this->movieDetails = [];
        $this->movieDetails = $this->movieModel->getMovieDetails($movieId);

        if (!$this->movieDetails) {
            $this->msgError = "Impossible de récupérer les informations du film.";
        }

        require_once 'src/view/movieEdit.php';
    }
  }
  
?>