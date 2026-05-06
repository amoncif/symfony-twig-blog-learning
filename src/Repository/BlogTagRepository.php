<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\BlogTag;
use App\Entity\BlogPost;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BlogTag>
 */
final class BlogTagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BlogTag::class);
    }

    /**
     * @return list<BlogTag>
     */
    public function findOrdered(): array
    {
        return $this->createQueryBuilder('tag')
            ->orderBy('tag.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<array{tag: BlogTag, postCount: int}>
     */
    public function findOrderedWithPublishedCount(int $limit = 20): array
    {
        $results = $this->createQueryBuilder('blogTag')
            ->select('blogTag AS tag, COUNT(post.id) AS postCount')
            ->leftJoin('blogTag.posts', 'post', 'WITH', 'post.status = :status AND post.publishedAt IS NOT NULL')
            ->setParameter('status', BlogPost::STATUS_PUBLISHED)
            ->groupBy('blogTag.id')
            ->having('COUNT(post.id) > 0')
            ->orderBy('postCount', 'DESC')
            ->addOrderBy('blogTag.name', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return array_map(
            static fn (array $result): array => [
                'tag' => $result['tag'],
                'postCount' => (int) $result['postCount'],
            ],
            $results,
        );
    }
}
