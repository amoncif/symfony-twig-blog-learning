<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\HomePage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<HomePage>
 */
final class HomePageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HomePage::class);
    }

    public function getHomepage(): HomePage
    {
        $page = $this->findOneBy([]);

        if (!$page instanceof HomePage) {
            throw new \RuntimeException('No homepage content found. Load fixtures first.');
        }

        return $page;
    }
}
