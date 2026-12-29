<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'accueil', methods: ['GET'])]
    public function accueil(): Response
    {
        return $this->redirectToRoute('profil_index');
    }

    #[Route('/index', name: 'page_index', methods: ['GET'])]
    public function index(): Response
    {
        return new Response('<html><body>Votre première page</body></html>');
    }

    #[Route('/bonjour/{nom}', name: 'bonjour', defaults: ['nom' => 'Inconnu'], methods: ['GET'])]
    public function bonjour(string $nom): Response
    {
        return $this->render('main/bonjour.html.twig', ['nom' => $nom]);
    }

    #[Route('/calcul/{n}', name: 'calcul', requirements: ['n' => '\d+'], methods: ['GET'])]
    public function calcul(int $n): Response
    {
        if ($n > 100) {
            return new Response('Valeur trop grande (max 100)', 400);
        }

        return new Response("Calcul : $n");
    }
}
