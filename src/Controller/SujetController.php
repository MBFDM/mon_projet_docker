<?php

namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SujetController extends AbstractController
{
    #[Route('/sujets', name: 'sujet_index', methods: ['GET'])]
    public function index(Request $request, TuteurProvider $provider): Response
    {
        $sujets = [];
        foreach ($provider->findAll() as $tuteur) {
            foreach ($tuteur['etudiants'] as $etudiant) {
                $sujets[] = [
                    'sujet' => $etudiant['sujet'],
                    'etudiant' => $etudiant['prenom'] . ' ' . $etudiant['nom'],
                    'tuteur' => $tuteur['prenom'] . ' ' . $tuteur['nom'],
                    'entreprise' => $tuteur['entreprise'],
                    'tuteur_id' => $tuteur['id'],
                ];
            }
        }

        $entreprises = array_unique(array_column($provider->findAll(), 'entreprise'));
        sort($entreprises);

        $entreprise = (string) $request->query->get('entreprise', '');
        if ($entreprise !== '') {
            $sujets = array_filter($sujets, static fn (array $s): bool => $s['entreprise'] === $entreprise);
        }

        return $this->render('sujet/index.html.twig', [
            'sujets' => $sujets,
            'entreprises' => $entreprises,
            'entreprise' => $entreprise,
        ]);
    }
}
