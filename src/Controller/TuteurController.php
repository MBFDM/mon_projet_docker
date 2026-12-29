<?php

namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TuteurController extends AbstractController
{
    #[Route('/tuteurs', name: 'tuteur_index', methods: ['GET'])]
    public function index(Request $request, TuteurProvider $provider): Response
    {
        $allowedSort = ['nom', 'entreprise', 'nb_etudiants'];
        $sort = (string) $request->query->get('sort', 'nom');
        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'nom';
        }

        $dir = strtolower((string) $request->query->get('dir', 'asc'));
        if (!in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'asc';
        }

        $vue = (string) $request->query->get('vue', 'table');
        $tuteurs = $provider->findAll();

        usort($tuteurs, static function (array $a, array $b) use ($sort, $dir): int {
            if ($sort === 'nb_etudiants') {
                $cmp = count($a['etudiants']) <=> count($b['etudiants']);
            } else {
                $cmp = strcmp((string) ($a[$sort] ?? ''), (string) ($b[$sort] ?? ''));
            }

            return $dir === 'desc' ? -$cmp : $cmp;
        });

        return $this->render('tuteur/index.html.twig', [
            'tuteurs' => $tuteurs,
            'sort' => $sort,
            'dir' => $dir,
            'vue' => $vue,
            'competences_labels' => TuteurProvider::COMPETENCES,
        ]);
    }

    #[Route('/tuteurs/{id}', name: 'tuteur_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, TuteurProvider $provider): Response
    {
        $tuteur = $provider->find($id);
        if ($tuteur === null) {
            throw $this->createNotFoundException('Tuteur introuvable');
        }

        return $this->render('tuteur/show.html.twig', [
            'tuteur' => $tuteur,
            'competences_labels' => TuteurProvider::COMPETENCES,
        ]);
    }
}