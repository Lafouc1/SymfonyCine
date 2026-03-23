<?php
namespace App\Service;
class TmdbService
{
private string $TMDBApiKey;
private string $TMDBToken;
/**
* @todo Gérer le cas où la variable TMDB_API_KEY n'existe pas dans le .env
*/
public function __construct()
{
// Utilisation de la clé API définie dans le fichier .env
$apiKey = $_ENV['TMDB_API_KEY'];
$this->TMDBApiKey = $apiKey;

$token = $_ENV['TMDB_TOKEN'];
$this->TMDBToken = $token;
}
/**
* Recherche de films à partir d'un terme donné (string)
*
* @param string $term
* @return array
*/
public function search(string $term): array
{
    // 1. Sécuriser le terme de recherche (gère les espaces et caractères spéciaux)
    $term = urlencode(trim($term));
    
    $ch = curl_init();
    // Utilisation du Token (plus moderne) au lieu de l'API Key dans l'URL pour être cohérent
    curl_setopt($ch, CURLOPT_URL, 'https://api.themoviedb.org/3/search/movie?query=' . $term . '&language=en-US');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $this->TMDBToken,
        "accept: application/json"
    ]);

    $resultat_curl = curl_exec($ch);
    $json = json_decode($resultat_curl);

    // 2. LA SÉCURITÉ : On vérifie si $json existe ET si la propriété results existe
    if (!$json || !isset($json->results)) {
        return []; // On renvoie un tableau vide au lieu de faire planter le site
    }

    foreach ($json->results as $item) {
        // ... (ton code de formatage d'image reste le même)
        $item->posterPath = ($item->poster_path) 
            ? 'https://image.tmdb.org/t/p/w500' . $item->poster_path 
            : 'https://tse1.mm.bing.net/th/id/OIP...';
    }

    return $json->results;
}
/**
* Recherche de films à partir d'un identifiant donné (int)
*
* @param int $id
* @return array
*/
public function searchById( int $id ): array
{
$endpoint = "https://api.themoviedb.org/3/movie/" . $id . "?language=en-US";
$ch = curl_init();
curl_setopt_array($ch, [
CURLOPT_URL => $endpoint,
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => "",
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 30,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => "GET",
CURLOPT_HTTPHEADER => [
"Authorization: Bearer " . $this->TMDBToken,
"accept: application/json"
],

]);
$resultat_curl = curl_exec($ch);
// On transforme le résultat de cURL en un objet JSON utilisable
$json = json_decode ( $resultat_curl, true );

// Ajout du chemin complet pour l'affiche
if (isset($json['poster_path']) && $json['poster_path']) {
    $json['posterPath'] = 'https://image.tmdb.org/t/p/w500' . $json['poster_path'];
}

// Renvoi du JSON transformé en tableau associatif
return $json;
}
public function discover()
{
// Endpoint
$endpoint = "https://api.themoviedb.org/3/discover/movie?include_adult=false&language=fr-FR";
$ch = curl_init();
curl_setopt_array($ch, [
CURLOPT_URL => $endpoint,
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => "",
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 30,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => "GET",
CURLOPT_HTTPHEADER => [
"Authorization: Bearer " . $this->TMDBToken,
"accept: application/json"
],
]);
$resultat_curl = curl_exec($ch);
// On transforme le résultat de cURL en un objet JSON utilisable
$json = json_decode ( $resultat_curl );
/**
* @TODO: Gestion de l'erreur
*/
// Renvoi du JSON
return $json->results;
}

 public function getMovieDetails(int $id): array
    {
        return $this->searchById($id);
    }

}