<?php
declare(strict_types=1);

class MovieModel extends Model
{
    protected string $table = 'movie';

    public function addMovie(string $title, string $summary, int $year, int|null $minutes, string|null $picture, int|null $category): bool
    {
        try {

            $request = $this->pdo->prepare(
                'INSERT INTO ' . $this->table . 
                ' (movie_title, movie_summary, movie_year, movie_time, movie_picture, id_category)' .
                ' VALUES (?, ?, ?, ?, ?, ?)'
            );
            $request->execute([$title, $summary, $year, $minutes, $picture, $category]);

            return true;

        } catch (PDOException $e) {

            var_dump($e->getMessage());
            return false;

        }
    }

    public function getMovieDetails(string $movieId): array
    {
        try {

            $request = $this->pdo->prepare('SELECT * FROM ' . $this->table . ' LEFT JOIN category ON id_category = category_id WHERE movie_id = ?');
            $request->execute([$movieId]);
            $movie = $request->fetch();

            if (!$movie) {
                return [];
            }

            return $movie;

        } catch (PDOException $e) {

            var_dump($e->getMessage());
            return [];

        }
    }

    public function deleteMovie(string $movieId): bool|null
    {
        try {

            $movie = $this->getMovieDetails($movieId);

            if (!$movie) {
                return false;
            }

            $request = $this->pdo->prepare('DELETE FROM ' . $this->table . ' WHERE movie_id = ?');
            $request->execute([$movieId]);

            return true;

        } catch (PDOException $e) {

            var_dump($e->getMessage());
            return null;

        }
    }

    public function markMovieAsSeen(string $movieId): bool|null
    {
        try {

            $movie = $this->getMovieDetails($movieId);

            if (!$movie) {
                return false;
            }
            
            $seen = $movie['movie_is_watched'] === 0 ? 1 : 0;

            $request = $this->pdo->prepare(
                'UPDATE ' . $this->table . ' SET movie_is_watched = ' . $seen .
                ' WHERE movie_id = ?'
            );
            $request->execute([$movieId]);

            return true;
        } catch (PDOException $e) {

            var_dump($e->getMessage());
            return null;

        }
    }

    public function rankMovie(string $movieId, int $movieRank): bool|null
    {
        try {

            $movie = $this->getMovieDetails($movieId);

            if (!$movie) {
                return false;
            }

            $request = $this->pdo->prepare('UPDATE ' . $this->table . ' SET movie_rank = ? WHERE movie_id = ?');
            $request->execute([$movieRank, $movieId]);

            return true;
            
        } catch (PDOException $e) {

            var_dump($e->getMessage());
            return null;

        }
    }
}

?>