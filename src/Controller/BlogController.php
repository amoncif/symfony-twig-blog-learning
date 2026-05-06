<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\BlogTag;
use App\Repository\BlogCategoryRepository;
use App\Repository\BlogPostRepository;
use App\Repository\BlogTagRepository;
use App\Service\HomePageProvider;
use App\Service\Seo\SeoViewModelFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'app_blog_teaser', methods: ['GET'])]
    public function index(
        Request $request,
        HomePageProvider $homePageProvider,
        BlogPostRepository $blogPostRepository,
        BlogCategoryRepository $blogCategoryRepository,
        BlogTagRepository $blogTagRepository,
        SeoViewModelFactory $seoViewModelFactory,
    ): Response {
        $page = $homePageProvider->getCurrent();
        $searchQuery = trim((string) $request->query->get('q', ''));
        $activeCategory = $this->resolveCategory($request->query->get('category'), $blogCategoryRepository);
        $activeTag = $this->resolveTag($request->query->get('tag'), $blogTagRepository);

        $totalPosts = $blogPostRepository->countPublished(
            $searchQuery !== '' ? $searchQuery : null,
            $activeCategory,
            $activeTag,
        );
        $perPage = $totalPosts;
        $currentPage = 1;
        $totalPages = 1;

        $posts = $totalPosts > 0
            ? $blogPostRepository->findPublishedAllFiltered(
                $searchQuery !== '' ? $searchQuery : null,
                $activeCategory,
                $activeTag,
            )
            : [];

        $queryFilters = [];
        if ($searchQuery !== '') {
            $queryFilters['q'] = $searchQuery;
        }
        if ($activeCategory instanceof BlogCategory) {
            $queryFilters['category'] = $activeCategory->getSlug();
        }
        if ($activeTag instanceof BlogTag) {
            $queryFilters['tag'] = $activeTag->getSlug();
        }

        $queryFiltersBase = $queryFilters;
        unset($queryFiltersBase['page']);

        $queryFiltersWithoutCategory = $queryFilters;
        unset($queryFiltersWithoutCategory['category']);

        $queryFiltersWithoutTag = $queryFilters;
        unset($queryFiltersWithoutTag['tag']);

        $queryFiltersWithoutTaxonomy = $queryFiltersBase;
        unset($queryFiltersWithoutTaxonomy['category'], $queryFiltersWithoutTaxonomy['tag']);

        $featuredPosts = $blogPostRepository->findFeaturedPublished(4);
        $popularPosts = $blogPostRepository->findRecentPublished(6);

        return $this->render('blog/index.html.twig', [
            'page' => $page,
            'posts' => $posts,
            'featuredPosts' => $featuredPosts,
            'popularPosts' => $popularPosts,
            'recentPosts' => array_slice($popularPosts, 0, 5),
            'categories' => $blogCategoryRepository->findOrderedWithPublishedCount(),
            'tags' => $blogTagRepository->findOrderedWithPublishedCount(12),
            'activeCategory' => $activeCategory,
            'activeTag' => $activeTag,
            'searchQuery' => $searchQuery,
            'queryFiltersBase' => $queryFiltersBase,
            'queryFilters' => $queryFilters,
            'queryFiltersWithoutCategory' => $queryFiltersWithoutCategory,
            'queryFiltersWithoutTag' => $queryFiltersWithoutTag,
            'queryFiltersWithoutTaxonomy' => $queryFiltersWithoutTaxonomy,
            'pagination' => [
                'currentPage' => $currentPage,
                'totalPages' => $totalPages,
                'totalPosts' => $totalPosts,
                'perPage' => $perPage,
            ],
            'sidebarAuthor' => $this->sidebarAuthor(),
            'seo' => $seoViewModelFactory->forBlogIndex($page, $searchQuery, $activeCategory, $activeTag),
        ]);
    }

    #[Route('/blog/{slug}', name: 'app_blog_show', methods: ['GET'])]
    public function show(
        string $slug,
        HomePageProvider $homePageProvider,
        BlogPostRepository $blogPostRepository,
        BlogCategoryRepository $blogCategoryRepository,
        BlogTagRepository $blogTagRepository,
        SeoViewModelFactory $seoViewModelFactory,
    ): Response {
        $post = $blogPostRepository->findPublishedBySlug($slug);

        if (!$post instanceof BlogPost) {
            throw $this->createNotFoundException('Article introuvable.');
        }

        $response = $this->renderPost(
            $post,
            $homePageProvider,
            $blogPostRepository,
            $blogCategoryRepository,
            $blogTagRepository,
            $seoViewModelFactory,
        );

        if ($post->isNoIndex()) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    #[Route('/admin/blog/post/{id}/preview', name: 'admin_blog_post_preview', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function preview(
        BlogPost $post,
        HomePageProvider $homePageProvider,
        BlogPostRepository $blogPostRepository,
        BlogCategoryRepository $blogCategoryRepository,
        BlogTagRepository $blogTagRepository,
        SeoViewModelFactory $seoViewModelFactory,
    ): Response {
        $response = $this->renderPost(
            $post,
            $homePageProvider,
            $blogPostRepository,
            $blogCategoryRepository,
            $blogTagRepository,
            $seoViewModelFactory,
        );

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }

    private function resolveCategory(mixed $slug, BlogCategoryRepository $repository): ?BlogCategory
    {
        if (!\is_string($slug) || '' === trim($slug)) {
            return null;
        }

        $category = $repository->findOneBy(['slug' => trim($slug)]);

        return $category instanceof BlogCategory ? $category : null;
    }

    private function resolveTag(mixed $slug, BlogTagRepository $repository): ?BlogTag
    {
        if (!\is_string($slug) || '' === trim($slug)) {
            return null;
        }

        $tag = $repository->findOneBy(['slug' => trim($slug)]);

        return $tag instanceof BlogTag ? $tag : null;
    }

    /**
     * @return array{name: string, role: string, description: string}
     */
    private function sidebarAuthor(): array
    {
        return [
            'name' => 'Moncif Aissaoui',
            'role' => 'Développeur PHP senior freelance',
            'description' => 'Symfony, Laravel, API Platform, WordPress et reprise d’existant avec une logique simple : clarifier, stabiliser et livrer utile.',
        ];
    }

    private function renderPost(
        BlogPost $post,
        HomePageProvider $homePageProvider,
        BlogPostRepository $blogPostRepository,
        BlogCategoryRepository $blogCategoryRepository,
        BlogTagRepository $blogTagRepository,
        SeoViewModelFactory $seoViewModelFactory,
    ): Response {
        $page = $homePageProvider->getCurrent();
        $recentPosts = array_values(array_filter(
            $blogPostRepository->findRecentPublished(5),
            static fn (BlogPost $recentPost): bool => $recentPost->getId() !== $post->getId(),
        ));
        $popularPosts = array_values(array_filter(
            $blogPostRepository->findFeaturedPublished(5),
            static fn (BlogPost $featuredPost): bool => $featuredPost->getId() !== $post->getId(),
        ));

        if ($popularPosts === []) {
            $popularPosts = $recentPosts;
        }

        return $this->render('blog/show.html.twig', [
            'page' => $page,
            'post' => $post,
            'relatedPosts' => $blogPostRepository->findRelatedPublished($post, 3),
            'recentPosts' => array_slice($recentPosts, 0, 4),
            'popularPosts' => array_slice($popularPosts, 0, 4),
            'categories' => $blogCategoryRepository->findOrderedWithPublishedCount(),
            'tags' => $blogTagRepository->findOrderedWithPublishedCount(12),
            'sidebarAuthor' => $this->sidebarAuthor(),
            'seo' => $seoViewModelFactory->forBlogPost($page, $post),
        ]);
    }
}
