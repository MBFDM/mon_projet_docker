<?php

namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FormController extends AbstractController
{
    private const CIVILITES = ['mme' => 'Madame', 'm' => 'Monsieur'];
    private const SECTEURS = ['banque' => 'Banque', 'industrie' => 'Industrie', 'services' => 'Services numériques'];
    private const LANGUES = ['fr' => 'Français', 'en' => 'Anglais', 'es' => 'Espagnol'];

    #[Route('/tuteurs/nouveau', name: 'tuteur_nouveau', methods: ['GET'])]
    public function nouveau(): Response
    {
        return $this->afficher([], []);
    }

    #[Route('/tuteurs/nouveau', name: 'tuteur_enregistrer', methods: ['POST'])]
    public function enregistrer(Request $request): Response
    {
        if (!$this->isCsrfTokenValid('tuteur_nouveau', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        $post = $request->request->all();
        $texte = static fn (string $cle): string => is_string($post[$cle] ?? null) ? trim($post[$cle]) : '';
        $liste = static fn (string $cle): array => array_values(array_filter((array) ($post[$cle] ?? []), 'is_string'));

        $valeurs = [];
        foreach (['civilite', 'nom', 'prenom', 'email', 'telephone', 'entreprise', 'secteur'] as $champ) {
            $valeurs[$champ] = $texte($champ);
        }
        $valeurs['competences'] = $liste('competences');
        $valeurs['langues'] = $liste('langues');

        $erreurs = [];
        if (!isset(self::CIVILITES[$valeurs['civilite']])) {
            $erreurs[] = 'Choisissez une civilité.';
        }
        foreach (['nom' => 'Le nom', 'prenom' => 'Le prénom', 'entreprise' => 'L\'entreprise'] as $champ => $libelle) {
            if ($valeurs[$champ] === '') {
                $erreurs[] = $libelle . ' est obligatoire.';
            }
        }
        if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[] = 'L\'adresse e-mail est invalide.';
        }
        if ($valeurs['telephone'] !== '' && !preg_match('/^0[1-9]( ?\d{2}){4}$/', $valeurs['telephone'])) {
            $erreurs[] = 'Le téléphone est invalide.';
        }
        if (!isset(self::SECTEURS[$valeurs['secteur']])) {
            $erreurs[] = 'Choisissez un secteur.';
        }
        if ($valeurs['competences'] === [] || array_diff($valeurs['competences'], array_keys(TuteurProvider::COMPETENCES)) !== []) {
            $erreurs[] = 'Choisissez au moins une compétence valide.';
        }
        if (array_diff($valeurs['langues'], array_keys(self::LANGUES)) !== []) {
            $erreurs[] = 'Langue inconnue.';
        }

        if ($erreurs !== []) {
            return $this->afficher($valeurs, $erreurs);
        }

        $this->addFlash('success', sprintf('Le tuteur %s %s a bien été enregistré.', $valeurs['prenom'], $valeurs['nom']));

        return $this->redirectToRoute('tuteur_index');
    }

    private function afficher(array $valeurs, array $erreurs): Response
    {
        return $this->render('form/nouveau.html.twig', [
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'civilites' => self::CIVILITES,
            'secteurs' => self::SECTEURS,
            'competences' => TuteurProvider::COMPETENCES,
            'langues' => self::LANGUES,
        ], new Response('', $erreurs === [] ? Response::HTTP_OK : Response::HTTP_UNPROCESSABLE_ENTITY));
    }
}
