<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\BlogPost;
use App\Entity\BlogCategory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BlogCategory>
 */
final class BlogCategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BlogCategory::class);
    }

    /**
     * @return list<BlogCategory>
     */
    public function findOrdered(): array
    {
        return $this->createQueryBuilder('category')
            ->orderBy('category.sortOrder', 'ASC')
            ->addOrderBy('category.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<array{category: BlogCategory, postCount: int}>
     */
    public function findOrderedWithPublishedCount(): array
    {
        $results = $this->createQueryBuilder('blogCategory')
            ->select('blogCategory AS category, COUNT(post.id) AS postCount')
            ->leftJoin('blogCategory.posts', 'post', 'WITH', 'post.status = :status AND post.publishedAt IS NOT NULL')
            ->setParameter('status', BlogPost::STATUS_PUBLISHED)
            ->groupBy('blogCategory.id')
            ->having('COUNT(post.id) > 0')
            ->orderBy('blogCategory.sortOrder', 'ASC')
            ->addOrderBy('blogCategory.name', 'ASC')
            ->getQuery()
            ->getResult();

        return array_map(
            static fn (array $result): array => [
                'category' => $result['category'],
                'postCount' => (int) $result['postCount'],
            ],
            $results,
        );
    }
}
