<?php

namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtudiantController extends AbstractController
{
    #[Route('/etudiants', name: 'etudiant_index', methods: ['GET'])]
    public function index(TuteurProvider $provider): Response
    {
        $etudiants = [];
        foreach ($provider->findAll() as $tuteur) {
            foreach ($tuteur['etudiants'] as $etudiant) {
                $etudiants[] = $etudiant + ['tuteur' => $tuteur];
            }
        }

        return $this->render('etudiant/index.html.twig', ['etudiants' => $etudiants]);
    }
}
