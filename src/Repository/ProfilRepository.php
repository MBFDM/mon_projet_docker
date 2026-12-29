<?php

namespace App\Repository;

use App\Entity\Profil;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\DBAL\Types\Types;

/**
 * @extends ServiceEntityRepository<Profil>
 */
class ProfilRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Profil::class);
    }

    /**
     * @return Profil[]
     */
    public function rechercher(string $ville, string $pseudo, string $sort = 'pseudo', string $dir = 'ASC'): array
    {
        $sortMap = [
            'pseudo' => 'p.pseudo',
            'dateInscription' => 'p.dateInscription',
        ];
        $orderField = $sortMap[$sort] ?? 'p.pseudo';
        $orderDir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.actif = :actif')
            ->setParameter('actif', true)
            ->orderBy($orderField, $orderDir);

        if ($ville !== '') {
            $qb->andWhere('p.ville = :ville')
                ->setParameter('ville', $ville);
        }

        if ($pseudo !== '') {
            $qb->andWhere('p.pseudo LIKE :pseudo')
                ->setParameter('pseudo', '%' . $pseudo . '%');
        }

        return $qb->getQuery()->getResult();
    }

    /** @return Profil[] */
    public function decouvrir(array $exclus, string $ville, ?int $ageMin, ?int $ageMax): array
    {
        $aujourdhui = new \DateTimeImmutable('today');

        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.actif = :actif')
            ->setParameter('actif', true)
            ->andWhere('p.id NOT IN (:exclus)')
            ->setParameter('exclus', $exclus)
            ->orderBy('p.dateInscription', 'DESC');

        if ($ville !== '') {
            $qb->andWhere('p.ville = :ville')
                ->setParameter('ville', $ville);
        }

        if ($ageMin !== null) {
            $qb->andWhere('p.dateNaissance <= :neAvant')
                ->setParameter('neAvant', $aujourdhui->modify("-{$ageMin} years"), Types::DATE_IMMUTABLE);
        }

        if ($ageMax !== null) {
            $limiteAgeMax = $ageMax + 1;
            $qb->andWhere('p.dateNaissance > :neApres')
                ->setParameter('neApres', $aujourdhui->modify("-{$limiteAgeMax} years"), Types::DATE_IMMUTABLE);
        }

        return $qb->getQuery()->getResult();
    }

    /** @return list<array{ville: string, nombre: string}> */
    public function compterParVille(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.ville AS ville, COUNT(p.id) AS nombre')
            ->andWhere('p.actif = :actif')
            ->setParameter('actif', true)
            ->groupBy('p.ville')
            ->orderBy('nombre', 'DESC')
            ->getQuery()
            ->getArrayResult();
    }
}