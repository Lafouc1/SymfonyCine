<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Psr\Log\LoggerInterface;

class HomeController extends AbstractController
{
    #[Route(path: '/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/error', name: 'app_error')]
    public function test_glitchip(LoggerInterface $logger): Response
    {
        $logger->error('💀💀💀💀 My custom fouc error.', ['some' => 'Context Data']);
        $logger->warning('💀💀💀💀 My custom fouc warning.', ['some' => 'Context Data']);
        $logger->info('💀💀💀💀 My custom fouc info.', ['some' => 'Context Data']);
        // will be available on glitchtip
        throw new \RuntimeException('new exception.');
        return $this->redirectToRoute('app_home');
    }
}
