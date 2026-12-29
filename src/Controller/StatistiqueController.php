<?php

namespace App\Controller;

use App\Repository\CoeurRepository;
use App\Repository\ProfilRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StatistiqueController extends AbstractController
{
    #[Route('/statistiques', name: 'stats_index', methods: ['GET'])]
    public function index(ProfilRepository $profilRepo, CoeurRepository $coeurRepo): Response
    {
        return $this->render('statistique/index.html.twig', [
            'nb_profils_actifs' => $profilRepo->count(['actif' => true]),
            'nb_coeurs' => $coeurRepo->count([]),
            'par_ville' => $profilRepo->compterParVille(),
            'plus_aimes' => $coeurRepo->lesPlusAimes(3),
        ]);
    }
}