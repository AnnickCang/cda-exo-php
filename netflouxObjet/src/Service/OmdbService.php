<?php

class OmdbService
{
  private string $apiKey;

  public function __construct()
  {
    $config = require 'config/omdb.php';
    $this->apiKey = $config['apiKey'];
  }

  public function search(string $title): array
  {
    $url = "http://www.omdbapi.com/?apikey=" . $this->apiKey . "&type=movie&s=" . urlencode($title);

    $json = file_get_contents($url);

    if ($json === false) {

        return [];

    } else {

        // json_decode : 2ème param à true -> tableau associatif
        $data = json_decode($json, true);

        if (!is_array($data) || ($data['Response'] ?? 'False') === 'False') {
            
            return [];

        } else {

            return $data["Search"];

        }
    }
  }

  public function getMovie(string $omdbId): array|null
  {
    $url = "http://www.omdbapi.com/?apikey=" . $this->apiKey . "&i=" . $omdbId;

    $json = file_get_contents($url);

    if ($json === false) {
        return null;
    }

    $data = json_decode($json, true);

    if (!is_array($data) || ($data['Response'] ?? 'False') === 'False') {
        return null;
    }

    // Sur Omdb, la durée est un texte '60 min' : le caster en int permet de ne récupérer que le nombre
    $minutes = (int) $data['Runtime'];

    return [
      'title'   => $data['Title'],
      'summary' => $data['Plot'],
      'year'    => (int) $data['Year'],
      'time'    => $minutes > 0 ? $minutes : null,
      'genres'  => explode(',', $data['Genre']),
      'picture' => $data['Poster'] !== 'N/A' ? $data['Poster'] : null,
    ];
  }
}

?>