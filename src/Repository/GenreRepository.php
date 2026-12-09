<?php

namespace App\Repository;

use App\Entity\Genre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Genre>
 */
class GenreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Genre::class);
    }

    public function findOneByNormalizedName(string $name): ?Genre
    {
        return $this->createQueryBuilder('genre')
            ->andWhere('LOWER(TRIM(genre.name)) = LOWER(TRIM(:name))')
            ->setParameter('name', $name)
            ->getQuery()
            ->getOneOrNullResult();
    }

}
