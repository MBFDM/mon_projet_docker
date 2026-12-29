<?php

namespace App\Controller;

use App\Entity\Profil;
use App\Repository\CoeurRepository;
use App\Repository\ProfilRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfilController extends AbstractController
{
    #[Route('/profils', name: 'profil_index', methods: ['GET'])]
    public function index(Request $request, ProfilRepository $repo): Response
    {
        $ville = trim((string) $request->query->get('ville', ''));
        $pseudo = trim((string) $request->query->get('pseudo', ''));
        $sort = (string) $request->query->get('sort', 'pseudo');
        $dir = (string) $request->query->get('dir', 'ASC');

        $profils = $repo->rechercher($ville, $pseudo, $sort, $dir);

        return $this->render('profil/index.html.twig', [
            'profils' => $profils,
            'ville' => $ville,
            'pseudo' => $pseudo,
            'sort' => $sort,
            'dir' => strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC',
        ]);
    }

    #[Route('/profils/nouveau', name: 'profil_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(Request $request, ProfilRepository $repo, EntityManagerInterface $em): Response
    {
        $valeurs = [];
        $erreurs = [];

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('profil_nouveau', (string) $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide');
            }

            [$valeurs, $erreurs, $dateNaissance] = $this->validerSaisie($request, $repo, null);

            if ($erreurs === []) {
                $profil = new Profil();
                $profil->setPseudo($valeurs['pseudo']);
                $profil->setDateNaissance($dateNaissance);
                $profil->setVille($valeurs['ville']);
                $profil->setDescription($valeurs['description']);
                $profil->setAccroche($valeurs['accroche'] !== '' ? $valeurs['accroche'] : null);

                $em->persist($profil);
                $em->flush();

                $this->addFlash('success', 'Profil créé avec succès.');

                return $this->redirectToRoute('profil_show', ['id' => $profil->getId()]);
            }
        }

        return $this->render('profil/formulaire.html.twig', [
            'titre' => 'Nouveau profil',
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'action' => 'profil_nouveau',
            'parametres' => [],
            'token_id' => 'profil_nouveau',
        ], $erreurs !== [] ? new Response('', Response::HTTP_UNPROCESSABLE_ENTITY) : new Response());
    }

    #[Route('/profils/{id<\d+>}', name: 'profil_show', methods: ['GET'])]
    public function show(int $id, Request $request, ProfilRepository $repo, CoeurRepository $coeurRepo): Response
    {
        $profil = $repo->find($id);
        if ($profil === null) {
            throw $this->createNotFoundException('Profil introuvable');
        }

        $moi = $this->profilCourant($request, $repo);
        $envoye = false;
        $recu = false;
        if ($moi !== null && $moi->getId() !== $profil->getId()) {
            $envoye = $coeurRepo->findOneBy(['emetteur' => $moi, 'destinataire' => $profil]) !== null;
            $recu = $coeurRepo->findOneBy(['emetteur' => $profil, 'destinataire' => $moi]) !== null;
        }

        return $this->render('profil/show.html.twig', [
            'profil' => $profil,
            'moi' => $moi,
            'envoye' => $envoye,
            'recu' => $recu,
            'match' => $envoye && $recu,
        ]);
    }

    #[Route('/profils/{id<\d+>}/modifier', name: 'profil_modifier', methods: ['GET', 'POST'])]
    public function modifier(int $id, Request $request, ProfilRepository $repo, EntityManagerInterface $em): Response
    {
        $profil = $repo->find($id);
        if ($profil === null) {
            throw $this->createNotFoundException('Profil introuvable');
        }

        $tokenId = 'profil_modifier_' . $id;
        $valeurs = [
            'pseudo' => (string) $profil->getPseudo(),
            'dateNaissance' => $profil->getDateNaissance() !== null
                ? $profil->getDateNaissance()->format('Y-m-d')
                : '',
            'ville' => (string) $profil->getVille(),
            'description' => (string) $profil->getDescription(),
            'accroche' => (string) $profil->getAccroche(),
        ];
        $erreurs = [];

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid($tokenId, (string) $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide');
            }

            [$valeurs, $erreurs, $dateNaissance] = $this->validerSaisie($request, $repo, $profil);

            if ($erreurs === []) {
                $profil->setPseudo($valeurs['pseudo']);
                $profil->setDateNaissance($dateNaissance);
                $profil->setVille($valeurs['ville']);
                $profil->setDescription($valeurs['description']);
                $profil->setAccroche($valeurs['accroche'] !== '' ? $valeurs['accroche'] : null);

                $em->flush();

                $this->addFlash('success', 'Profil mis à jour.');

                return $this->redirectToRoute('profil_show', ['id' => $profil->getId()]);
            }
        }

        return $this->render('profil/formulaire.html.twig', [
            'titre' => 'Modifier le profil',
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'action' => 'profil_modifier',
            'parametres' => ['id' => $id],
            'token_id' => $tokenId,
        ], $erreurs !== [] ? new Response('', Response::HTTP_UNPROCESSABLE_ENTITY) : new Response());
    }

    #[Route('/profils/{id<\d+>}/desactiver', name: 'profil_desactiver', methods: ['POST'])]
    public function desactiver(int $id, Request $request, ProfilRepository $repo, EntityManagerInterface $em): Response
    {
        $profil = $repo->find($id);
        if ($profil === null) {
            throw $this->createNotFoundException('Profil introuvable');
        }

        if (!$this->isCsrfTokenValid('profil_desactiver_' . $id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        $profil->setActif(false);
        $em->flush();

        $this->addFlash('success', 'Profil désactivé.');

        return $this->redirectToRoute('profil_index');
    }

    #[Route('/profils/{id<\d+>}/supprimer', name: 'profil_supprimer', methods: ['POST'])]
    public function supprimer(int $id, Request $request, ProfilRepository $repo, EntityManagerInterface $em): Response
    {
        $profil = $repo->find($id);
        if ($profil === null) {
            throw $this->createNotFoundException('Profil introuvable');
        }

        if (!$this->isCsrfTokenValid('profil_supprimer_' . $id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        $em->remove($profil);
        $em->flush();

        $this->addFlash('success', 'Profil supprimé définitivement.');

        return $this->redirectToRoute('profil_index');
    }

    #[Route('/decouvrir', name: 'profil_decouvrir', methods: ['GET'])]
    public function decouvrir(Request $request, ProfilRepository $repo, CoeurRepository $coeurRepo): Response
    {
        $moi = $this->profilCourant($request, $repo);
        if ($moi === null) {
            $this->addFlash('warning', 'Choisissez d\'abord un profil.');

            return $this->redirectToRoute('demo_connexion');
        }

        $ville = trim((string) $request->query->get('ville', ''));
        $saisieMin = trim((string) $request->query->get('ageMin', ''));
        $saisieMax = trim((string) $request->query->get('ageMax', ''));
        $ageMin = ctype_digit($saisieMin) ? (int) $saisieMin : null;
        $ageMax = ctype_digit($saisieMax) ? (int) $saisieMax : null;

        $erreur = null;
        $profils = [];

        if (($ageMin !== null && ($ageMin < 18 || $ageMin > 99)) || ($ageMax !== null && ($ageMax < 18 || $ageMax > 99))) {
            $erreur = 'Les âges doivent être compris entre 18 et 99 ans.';
        } elseif ($ageMin !== null && $ageMax !== null && $ageMin > $ageMax) {
            $erreur = 'L\'âge minimum ne peut pas dépasser l\'âge maximum.';
        } else {
            $exclus = [$moi->getId()];
            foreach ($coeurRepo->findBy(['emetteur' => $moi]) as $coeur) {
                $exclus[] = $coeur->getDestinataire()->getId();
            }
            $profils = $repo->decouvrir($exclus, $ville, $ageMin, $ageMax);
        }

        return $this->render('profil/decouvrir.html.twig', [
            'profils' => $profils,
            'ville' => $ville,
            'ageMin' => $saisieMin,
            'ageMax' => $saisieMax,
            'erreur' => $erreur,
        ]);
    }

    private function profilCourant(Request $request, ProfilRepository $repo): ?Profil
    {
        $id = $request->getSession()->get('profil_id');
        $profil = $id ? $repo->find($id) : null;

        return ($profil && $profil->isActif()) ? $profil : null;
    }

    /**
     * @return array{0: array<string, string>, 1: list<string>, 2: ?\DateTimeImmutable}
     */
    private function validerSaisie(Request $request, ProfilRepository $repo, ?Profil $courant): array
    {
        $valeurs = [
            'pseudo' => trim((string) $request->request->get('pseudo', '')),
            'dateNaissance' => trim((string) $request->request->get('dateNaissance', '')),
            'ville' => trim((string) $request->request->get('ville', '')),
            'description' => trim((string) $request->request->get('description', '')),
            'accroche' => trim((string) $request->request->get('accroche', '')),
        ];

        $erreurs = [];

        if ($valeurs['pseudo'] === '' || mb_strlen($valeurs['pseudo']) > 50) {
            $erreurs[] = 'Le pseudo est obligatoire (50 caractères maximum).';
        } else {
            $existant = $repo->findOneBy(['pseudo' => $valeurs['pseudo']]);
            if ($existant !== null && ($courant === null || $existant->getId() !== $courant->getId())) {
                $erreurs[] = 'Ce pseudo est déjà utilisé.';
            }
        }

        if ($valeurs['ville'] === '' || mb_strlen($valeurs['ville']) > 100) {
            $erreurs[] = 'La ville est obligatoire (100 caractères maximum).';
        }

        if ($valeurs['description'] === '') {
            $erreurs[] = 'La présentation est obligatoire.';
        }

        if (mb_strlen($valeurs['accroche']) > 120) {
            $erreurs[] = 'L\'accroche est limitée à 120 caractères.';
        }

        $dateNaissance = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['dateNaissance']);
        if ($dateNaissance === false || $dateNaissance->format('Y-m-d') !== $valeurs['dateNaissance']) {
            $erreurs[] = 'La date de naissance est invalide.';
            $dateNaissance = null;
        } else {
            $limiteMajeur = (new \DateTimeImmutable('today'))->modify('-18 years');
            if ($dateNaissance > $limiteMajeur) {
                $erreurs[] = 'La personne doit être majeure (au moins 18 ans).';
            }
        }

        return [$valeurs, $erreurs, $dateNaissance];
    }
}