<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ContactRequest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ContactRequest>
 */
final class ContactRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContactRequest::class);
    }

    public function countRecentSubmissions(string $ipAddress, int $windowInMinutes = 30): int
    {
        $threshold = (new \DateTimeImmutable())->modify(sprintf('-%d minutes', $windowInMinutes));

        return (int) $this->createQueryBuilder('request')
            ->select('COUNT(request.id)')
            ->andWhere('request.ipAddress = :ipAddress')
            ->andWhere('request.createdAt >= :threshold')
            ->setParameter('ipAddress', $ipAddress)
            ->setParameter('threshold', $threshold)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
