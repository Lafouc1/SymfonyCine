<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Form\Movie1Type;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\TmdbService;

#[Route('/movie')]
final class MovieController extends AbstractController
{
    #[Route(name: 'app_movie_index', methods: ['GET'])]
    public function index(MovieRepository $movieRepository): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $movieRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_movie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $movie = new Movie();
        $form = $this->createForm(Movie1Type::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($movie);
            $entityManager->flush();

            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/new.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_movie_show', methods: ['GET'])]
    public function show(Movie $movie): Response
    {
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_movie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Movie $movie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(Movie1Type::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie/edit.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_movie_delete', methods: ['POST'])]
    public function delete(Request $request, Movie $movie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$movie->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($movie);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
    }


    // Méthodes personnalisées

    // Fonction pour ajouter un film à la base de données à partir des données récupérées de l'API TMDb
    #[Route('_add', name: 'app_movie_add_local', methods: ['GET'])]
    public function addMovieToDatabase(Request $request, EntityManagerInterface $entityManager, TmdbService $tmdbService, MovieRepository $movieRepository): Response
    {
        // 1. Récupérer les données du film sélectionné depuis la requête
        $tmdbId = $request->query->get('id');
        if (!$tmdbId) {
            $this->addFlash('error', 'Identifiant de film manquant.');
            return $this->redirect($request->headers->get('referer') ?: $this->generateUrl('app_movie_index'));
        }

        // 2. Récupérer les détails depuis l'API TMDb
        $movieData = $tmdbService->getMovieDetails($tmdbId);

        // 3. Vérifier qu'un film portant le même titre n'existe pas déjà
        $existing = $movieRepository->findOneBy(['title' => $movieData['title']]);
        if ($existing) {
            $this->addFlash('error', 'Le film « '.$movieData['title'].' » est déjà enregistré.');
            // retourne à la page précédente ou à l'index
            return $this->redirect($request->headers->get('referer') ?: $this->generateUrl('app_movie_index'));
        }

        // 4. Créer une nouvelle instance de Movie et remplir ses propriétés
        $movie = new Movie();
        $movie->setTitle($movieData['title']);
        $movie->setOriginalTitle($movieData['original_title']);
        $movie->setOverview($movieData['overview']);
        $movie->setPosterPath('https://image.tmdb.org/t/p/w500' . $movieData['poster_path']);
        $movie->setReleaseDate(new \DateTime($movieData['release_date']));
        $movie->setCreatedAt(new \DateTime());
        $movie->setUpdatedAt(new \DateTime());

        // 4. Enregistrer le film en base de données

        $entityManager->persist($movie);
        $entityManager->flush();

        $this->addFlash('success', 'Successful added !');

        return $this->redirectToRoute('app_movie_index');
    }

    // Méthode de test pour ajouter le film Avatar en base de données
    //ROUTE D'EXEMPLE ☣️☣️☣️ (TEST DE FONCTIONNEMENT)
    
    #[Route('_addavatar', name: 'app_movie_add_avatar', methods: ['GET'])]
    public function addAvatar(EntityManagerInterface $entityManager): Response
    {
        // 1. Données du film Avatar
    
        // 2. Création d'une nouvelle instance de Movie pour Avatar

        $avatar = new Movie();

        // 3. Remplir les propriétés de l'entité Movie avec les données d'Avatar

        $avatar->setTitle('Avatar');
        $avatar->setOriginalTitle('Avatar');
        $avatar->setOverview('A paraplegic Marine dispatched to the moon Pandora on a unique mission becomes torn between following his orders and protecting the world he feels is his home.');
        $avatar->setPosterPath('https://image.tmdb.org/t/p/w500/6EiRUlT1qQzZyAM5sGZ0YlAYnD.jpg');
        $avatar->setReleaseDate(new \DateTime('2009-12-18'));
        $avatar->setCreatedAt(new \DateTime());
        $avatar->setUpdatedAt(new \DateTime());

        // 4. Enregistrer le film Avatar en base de données

            $entityManager->persist($avatar);
            $entityManager->flush();
    
        // 5. Afficher un message de succès ou d'erreur

        return new Response('Film Avatar ajouté avec succès !');

        // 6. Réponse

        return $this->redirectToRoute('app_movie_index');
    }

    #[Route('_search-tmdb/{query}', name: 'app_movie_search_tmdb', methods: ['GET'], defaults: ['query' => ''])]
    public function searchTmdb(Request $request, TmdbService $tmdbService, string $query = ''): Response
    {
        // 1. Si le formulaire envoie un paramètre GET, rediriger vers la route avec paramètre de chemin
        $term = $request->query->get('query', '');
        if ($term !== '' && $term !== $query) {
            return $this->redirectToRoute('app_movie_search_tmdb', [
                'query' => $term,
            ]);
        }

        // 2. Utiliser le service TmdbService pour effectuer la recherche

            $term = $query;
        $movies = [];
        if ($term !== '') {
            $movies = $tmdbService->search($term);
        }

        // 3. Afficher les résultats de la recherche dans une vue Twig

        // utiliser la vue dédiée aux résultats TMDB
        return $this->render('movie/index_tmdb.html.twig', [
            'movies' => $movies,
            'query'  => $term,
        ]);
    }

    #[Route('_search', name: 'app_movie_search', methods: ['GET'])]
    public function search(Request $request, MovieRepository $movieRepository): Response
    {
        // 1. Récupérer le terme de recherche depuis les paramètres GET (clé différente de la recherche TMDB)
        $term = $request->query->get('local_query', '');

        // 2. Utiliser le MovieRepository pour rechercher les films correspondants
        $movies = [];
        if ($term !== '') {
            $movies = $movieRepository->searchByTitle($term);
        }

        // 3. Afficher les résultats de la recherche dans une vue Twig
        return $this->render('movie/index.html.twig', [
            'movies'     => $movies,
            'localQuery' => $term,
        ]);
    }
}
