<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\BlogTag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BlogPost>
 */
final class BlogPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BlogPost::class);
    }

    /**
     * @return list<BlogPost>
     */
    public function findPublished(?string $search = null, ?BlogCategory $category = null, ?BlogTag $tag = null, int $limit = 20): array
    {
        return $this->findPublishedPaginated($search, $category, $tag, $limit, 0);
    }

    /**
     * @return list<BlogPost>
     */
    public function findPublishedPaginated(
        ?string $search = null,
        ?BlogCategory $category = null,
        ?BlogTag $tag = null,
        int $limit = 20,
        int $offset = 0,
    ): array {
        $queryBuilder = $this->createFilteredPublishedQueryBuilder($search, $category, $tag)
            ->leftJoin('post.primaryCategory', 'category')->addSelect('category')
            ->leftJoin('post.tags', 'tag')->addSelect('tag')
            ->setMaxResults(max(1, $limit))
            ->setFirstResult(max(0, $offset));

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * @return list<BlogPost>
     */
    public function findPublishedAllFiltered(?string $search = null, ?BlogCategory $category = null, ?BlogTag $tag = null): array
    {
        return $this->createFilteredPublishedQueryBuilder($search, $category, $tag)
            ->leftJoin('post.primaryCategory', 'category')->addSelect('category')
            ->leftJoin('post.tags', 'tag')->addSelect('tag')
            ->getQuery()
            ->getResult();
    }

    public function countPublished(?string $search = null, ?BlogCategory $category = null, ?BlogTag $tag = null): int
    {
        $queryBuilder = $this->createFilteredPublishedQueryBuilder($search, $category, $tag)
            ->select('COUNT(DISTINCT post.id)');

        return (int) $queryBuilder->getQuery()->getSingleScalarResult();
    }

    private function createFilteredPublishedQueryBuilder(?string $search = null, ?BlogCategory $category = null, ?BlogTag $tag = null): QueryBuilder
    {
        $queryBuilder = $this->createPublishedQueryBuilder();

        if ($search !== null && '' !== trim($search)) {
            $queryBuilder
                ->andWhere('post.title LIKE :search OR post.excerpt LIKE :search OR post.content LIKE :search')
                ->setParameter('search', '%' . trim($search) . '%');
        }

        if ($category instanceof BlogCategory) {
            $queryBuilder
                ->andWhere('post.primaryCategory = :category')
                ->setParameter('category', $category);
        }

        if ($tag instanceof BlogTag) {
            $queryBuilder
                ->andWhere(':tag MEMBER OF post.tags')
                ->setParameter('tag', $tag);
        }

        return $queryBuilder;
    }

    public function findPublishedBySlug(string $slug): ?BlogPost
    {
        return $this->createPublishedQueryBuilder()
            ->leftJoin('post.primaryCategory', 'category')->addSelect('category')
            ->leftJoin('post.tags', 'tag')->addSelect('tag')
            ->andWhere('post.slug = :slug')
            ->setParameter('slug', trim($slug))
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return list<BlogPost>
     */
    public function findRecentPublished(int $limit = 5): array
    {
        return $this->createPublishedQueryBuilder()
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<BlogPost>
     */
    public function findFeaturedPublished(int $limit = 3): array
    {
        return $this->createPublishedQueryBuilder()
            ->andWhere('post.featured = :featured')
            ->setParameter('featured', true)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<BlogPost>
     */
    public function findRelatedPublished(BlogPost $blogPost, int $limit = 3): array
    {
        $queryBuilder = $this->createPublishedQueryBuilder()
            ->andWhere('post != :post')
            ->setParameter('post', $blogPost)
            ->setMaxResults($limit);

        if ($blogPost->getPrimaryCategory() instanceof BlogCategory) {
            $queryBuilder
                ->andWhere('post.primaryCategory = :category')
                ->setParameter('category', $blogPost->getPrimaryCategory());
        }

        return $queryBuilder->getQuery()->getResult();
    }

    private function createPublishedQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('post')
            ->andWhere('post.status = :status')
            ->andWhere('post.publishedAt IS NOT NULL')
            ->setParameter('status', BlogPost::STATUS_PUBLISHED)
            ->orderBy('post.publishedAt', 'DESC')
            ->addOrderBy('post.id', 'DESC');
    }
}
