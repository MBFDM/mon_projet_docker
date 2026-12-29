<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('initiales', [$this, 'initiales']),
            new TwigFilter('tel', [$this, 'tel'], ['is_safe' => ['html']]),
        ];
    }

    public function initiales(array $personne): string
    {
        return mb_strtoupper(mb_substr($personne['prenom'], 0, 1)) . '. '
            . mb_strtoupper(mb_substr($personne['nom'], 0, 1)) . '.';
    }

    public function tel(?string $numero): string
    {
        if ($numero === null || $numero === '') {
            return '—';
        }

        // is_safe désactive l'échappement de Twig : on échappe nous-mêmes.
        return sprintf(
            '<a href="tel:%s">%s</a>',
            htmlspecialchars(str_replace(' ', '', $numero), ENT_QUOTES),
            htmlspecialchars($numero, ENT_QUOTES)
        );
    }
}
