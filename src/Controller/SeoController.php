<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BlogPostRepository;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class SeoController extends AbstractController
{
    public function __construct(
        private readonly string $siteUrl,
    ) {
    }

    #[Route('/robots.txt', name: 'app_robots_txt', methods: ['GET'])]
    public function robots(): Response
    {
        $response = new Response(
            $this->renderView('seo/robots.txt.twig', [
                'sitemapUrl' => $this->normalizeAbsoluteUrl(
                    $this->generateUrl('app_sitemap', [], UrlGeneratorInterface::ABSOLUTE_URL),
                ),
            ]),
        );
        $response->headers->set('Content-Type', 'text/plain; charset=UTF-8');

        return $response;
    }

    #[Route('/sitemap.xml', name: 'app_sitemap', methods: ['GET'])]
    public function sitemap(BlogPostRepository $blogPostRepository): Response
    {
        $lastModified = (new DateTimeImmutable())->format(DATE_ATOM);
        $urls = [
            [
                'loc' => $this->normalizeAbsoluteUrl(
                    $this->generateUrl('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL),
                ),
                'lastmod' => $lastModified,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => $this->normalizeAbsoluteUrl(
                    $this->generateUrl('app_blog_teaser', [], UrlGeneratorInterface::ABSOLUTE_URL),
                ),
                'lastmod' => $lastModified,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => $this->normalizeAbsoluteUrl(
                    $this->generateUrl('app_legal_notices', [], UrlGeneratorInterface::ABSOLUTE_URL),
                ),
                'lastmod' => $lastModified,
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
            [
                'loc' => $this->normalizeAbsoluteUrl(
                    $this->generateUrl('app_privacy_policy', [], UrlGeneratorInterface::ABSOLUTE_URL),
                ),
                'lastmod' => $lastModified,
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
        ];

        foreach ($blogPostRepository->findPublished(limit: 200) as $post) {
            if ($post->isNoIndex()) {
                continue;
            }

            $urls[] = [
                'loc' => $this->normalizeAbsoluteUrl(
                    $this->generateUrl('app_blog_show', ['slug' => $post->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                ),
                'lastmod' => ($post->getUpdatedAt() ?? $post->getPublishedAt() ?? new DateTimeImmutable())->format(DATE_ATOM),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        $response = new Response(
            $this->renderView('seo/sitemap.xml.twig', [
                'urls' => $urls,
            ]),
        );
        $response->headers->set('Content-Type', 'application/xml; charset=UTF-8');

        return $response;
    }

    private function normalizeAbsoluteUrl(string $url): string
    {
        $parsedUrl = parse_url($url);

        if (!\is_array($parsedUrl)) {
            return $url;
        }

        $host = $parsedUrl['host'] ?? null;

        if ($host === null || \in_array($host, ['localhost', '127.0.0.1'], true)) {
            return $url;
        }

        if (($parsedUrl['scheme'] ?? null) !== 'http') {
            return $url;
        }

        return preg_replace('#^http://#', 'https://', $url, 1) ?? $url;
    }
}
