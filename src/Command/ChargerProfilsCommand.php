<?php

namespace App\Command;

use App\Entity\Profil;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ChargerProfilsCommand extends Command
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;

        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('app:charger-profils')
            ->setDescription('Charge au moins 10 profils fictifs majeurs répartis sur 3 villes.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $donnees = [
            ['Lune29', '1998-05-12', 'Brest', 'Cinéma et randonnée.'],
            ['Pixel35', '1995-11-03', 'Rennes', 'Jeux et cuisine.'],
            ['Maree29', '2000-02-18', 'Brest', 'Musique et voile.'],
            ['Escapade', '1993-08-21', 'Quimper', 'Voyages et lecture.'],
            ['Armor35', '1991-04-09', 'Rennes', 'Photo argentique et café.'],
            ['TyZef29', '2002-12-01', 'Brest', 'Escalade et BD.'],
            ['Korrigan', '1989-07-17', 'Quimper', 'Randonnée côtière et jazz.'],
            ['Breizh35', '1997-09-25', 'Rennes', 'Théâtre et pâtisserie.'],
            ['Phare29', '1994-01-30', 'Brest', 'Natation et podcasts.'],
            ['Chouchen', '2001-06-14', 'Quimper', 'Vélo et cuisine végétale.'],
        ];

        $repo = $this->em->getRepository(Profil::class);
        $ajoutes = 0;

        foreach ($donnees as [$pseudo, $date, $ville, $description]) {
            if ($repo->findOneBy(['pseudo' => $pseudo]) !== null) {
                continue;
            }

            $profil = new Profil();
            $profil->setPseudo($pseudo);
            $profil->setDateNaissance(new \DateTimeImmutable($date));
            $profil->setVille($ville);
            $profil->setDescription($description);

            $this->em->persist($profil);
            ++$ajoutes;
        }

        $this->em->flush();
        $output->writeln(sprintf('%d profil(s) ajouté(s).', $ajoutes));

        return Command::SUCCESS;
    }
}