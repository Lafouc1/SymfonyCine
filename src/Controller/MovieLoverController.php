<?php

namespace App\Controller;

use App\Entity\MovieLover;
use App\Form\MovieLover1Type;
use App\Repository\MovieLoverRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/movie_lover')]
final class MovieLoverController extends AbstractController
{
    #[Route(name: 'app_movie_lover_index', methods: ['GET'])]
    public function index(MovieLoverRepository $movieLoverRepository): Response
    {
        return $this->render('movie_lover/index.html.twig', [
            'movie_lovers' => $movieLoverRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_movie_lover_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $movieLover = new MovieLover();
        $form = $this->createForm(MovieLover1Type::class, $movieLover);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($movieLover);
            $entityManager->flush();

            return $this->redirectToRoute('app_movie_lover_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie_lover/new.html.twig', [
            'movie_lover' => $movieLover,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_movie_lover_show', methods: ['GET'])]
    public function show(MovieLover $movieLover): Response
    {
        return $this->render('movie_lover/show.html.twig', [
            'movie_lover' => $movieLover,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_movie_lover_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MovieLover $movieLover, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MovieLover1Type::class, $movieLover);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_movie_lover_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movie_lover/edit.html.twig', [
            'movie_lover' => $movieLover,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_movie_lover_delete', methods: ['POST'])]
    public function delete(Request $request, MovieLover $movieLover, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$movieLover->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($movieLover);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_movie_lover_index', [], Response::HTTP_SEE_OTHER);
    }
}
