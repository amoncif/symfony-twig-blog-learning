<?php

declare(strict_types=1);

namespace App\Service\Seo;

use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\BlogTag;
use App\Entity\HomePage;
use Symfony\Component\Asset\Packages;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final readonly class SeoViewModelFactory
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        private Packages $packages,
        private string $siteUrl,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function forHomePage(HomePage $page): array
    {
        $canonicalUrl = $this->normalizeAbsoluteUrl(
            $this->urlGenerator->generate('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL),
        );
        $ogImageUrl = $this->resolveUploadUrl($page->getHeroImageLightPath(), 'uploads/homepage')
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('uploads/homepage/hero-1775224541.png'));
        $faviconUrl = $this->resolveUploadUrl($page->getBrandLogoPath(), 'uploads/branding')
            ?? $ogImageUrl
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('favicon.svg'));

        $title = 'Moncif Aissaoui | Développeur PHP freelance Symfony, Laravel, API Platform et WordPress';
        $description = 'Développeur PHP senior freelance en France. Symfony, Laravel, API Platform, WordPress, APIs sur mesure, back-offices métier et reprise de projets PHP existants.';

        return [
            'title' => $title,
            'meta_description' => $description,
            'canonical' => $canonicalUrl,
            'favicon' => $faviconUrl,
            'robots' => 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
            'og_type' => 'website',
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImageUrl,
            'og_image_width' => '1600',
            'og_image_height' => '1200',
            'og_image_alt' => 'Moncif Aissaoui, développeur PHP senior freelance',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $title,
            'twitter_description' => $description,
            'twitter_image' => $ogImageUrl,
            'preload_image' => $ogImageUrl,
            'structured_data' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'Person',
                    'name' => 'Moncif Aissaoui',
                    'url' => $canonicalUrl,
                    'image' => $ogImageUrl,
                    'jobTitle' => 'Développeur PHP senior freelance',
                    'worksFor' => [
                        '@type' => 'ProfessionalService',
                        'name' => 'LeMoncef',
                    ],
                    'sameAs' => array_values(array_filter(array_map(
                        static fn ($socialLink) => $socialLink->getUrl(),
                        $page->getSocialLinks()->toArray(),
                    ), static fn (string $url): bool => str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))),
                    'knowsAbout' => [
                        'PHP',
                        'Symfony',
                        'Laravel',
                        'API Platform',
                        'WordPress',
                        'Twig',
                        'React',
                        'Vue.js',
                        'PostgreSQL',
                        'Docker',
                    ],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressCountry' => 'FR',
                    ],
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => 'Moncif Aissaoui',
                    'url' => $canonicalUrl,
                    'description' => $description,
                    'inLanguage' => 'fr-FR',
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'ProfessionalService',
                    'name' => 'Moncif Aissaoui',
                    'url' => $canonicalUrl,
                    'image' => $ogImageUrl,
                    'logo' => $faviconUrl,
                    'description' => 'Développement PHP freelance, Symfony, Laravel, API Platform, WordPress, APIs et back-offices.',
                    'areaServed' => 'France',
                    'serviceType' => [
                        'Application web métier',
                        'API sur mesure',
                        'Back-office administrable',
                        'WordPress professionnel',
                        'Maintenance et refonte backend',
                    ],
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebPage',
                    'name' => $title,
                    'url' => $canonicalUrl,
                    'description' => $description,
                    'primaryImageOfPage' => [
                        '@type' => 'ImageObject',
                        'url' => $ogImageUrl,
                        'width' => 1600,
                        'height' => 1200,
                    ],
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => 'Moncif Aissaoui',
                        'url' => $canonicalUrl,
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function forContentPage(HomePage $page, string $title, string $description, string $routeName): array
    {
        $canonicalUrl = $this->normalizeAbsoluteUrl(
            $this->urlGenerator->generate($routeName, [], UrlGeneratorInterface::ABSOLUTE_URL),
        );
        $siteUrl = $this->normalizeAbsoluteUrl(
            $this->urlGenerator->generate('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL),
        );
        $ogImageUrl = $this->resolveUploadUrl($page->getHeroImageLightPath(), 'uploads/homepage')
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('uploads/homepage/hero-1775224541.png'));
        $faviconUrl = $this->resolveUploadUrl($page->getBrandLogoPath(), 'uploads/branding')
            ?? $ogImageUrl
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('favicon.svg'));

        return [
            'title' => $title,
            'meta_description' => $description,
            'canonical' => $canonicalUrl,
            'favicon' => $faviconUrl,
            'robots' => 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
            'og_type' => 'article',
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImageUrl,
            'og_image_width' => '1600',
            'og_image_height' => '1200',
            'og_image_alt' => $page->getHeroTitle(),
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $title,
            'twitter_description' => $description,
            'twitter_image' => $ogImageUrl,
            'structured_data' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebPage',
                    'name' => $title,
                    'url' => $canonicalUrl,
                    'description' => $description,
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => 'Moncif Aissaoui',
                        'url' => $siteUrl,
                    ],
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Accueil',
                            'item' => $siteUrl,
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => $title,
                            'item' => $canonicalUrl,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function forNoIndexPage(string $title): array
    {
        return [
            'title' => $title,
            'meta_description' => 'Accès à l’administration du portfolio.',
            'favicon' => $this->normalizeAbsoluteUrl($this->packages->getUrl('uploads/homepage/hero-1775224541.png')),
            'robots' => 'noindex,nofollow',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function forBlogIndex(HomePage $page, ?string $searchQuery = null, ?BlogCategory $category = null, ?BlogTag $tag = null): array
    {
        $canonicalUrl = $this->normalizeAbsoluteUrl(
            $this->urlGenerator->generate('app_blog_teaser', [], UrlGeneratorInterface::ABSOLUTE_URL),
        );
        $canonicalParameters = [];

        if ($category instanceof BlogCategory) {
            $canonicalParameters['category'] = $category->getSlug();
        }

        if ($tag instanceof BlogTag) {
            $canonicalParameters['tag'] = $tag->getSlug();
        }

        if ($searchQuery !== null && '' !== trim($searchQuery)) {
            $canonicalParameters['q'] = trim($searchQuery);
        }

        if ($canonicalParameters !== []) {
            $canonicalUrl .= '?' . http_build_query($canonicalParameters);
        }
        $ogImageUrl = $this->resolveUploadUrl($page->getHeroImageLightPath(), 'uploads/homepage')
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('uploads/homepage/hero-1775224541.png'));
        $faviconUrl = $this->resolveUploadUrl($page->getBrandLogoPath(), 'uploads/branding')
            ?? $ogImageUrl
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('favicon.svg'));

        $title = 'Blog PHP, Symfony, API Platform et WordPress | Moncif Aissaoui';
        $description = 'Articles terrain sur Symfony, Laravel, API Platform, maintenance backend, reprise d’existant, WordPress administrable et applications métier.';

        if ($category instanceof BlogCategory) {
            $title = sprintf('%s | Blog de Moncif Aissaoui', $category->getName());
            $description = $category->getDescription() !== ''
                ? $category->getDescription()
                : $description;
        }

        if ($tag instanceof BlogTag) {
            $title = sprintf('Articles autour de %s | Moncif Aissaoui', $tag->getName());
        }

        if ($searchQuery !== null && '' !== trim($searchQuery)) {
            $title = sprintf('Recherche blog : %s | Moncif Aissaoui', trim($searchQuery));
        }

        return [
            'title' => $title,
            'meta_description' => $description,
            'canonical' => $canonicalUrl,
            'favicon' => $faviconUrl,
            'robots' => ($searchQuery !== null && '' !== trim($searchQuery))
                ? 'noindex,follow'
                : 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
            'og_type' => 'website',
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImageUrl,
            'og_image_alt' => 'Blog technique de Moncif Aissaoui',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $title,
            'twitter_description' => $description,
            'twitter_image' => $ogImageUrl,
            'structured_data' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => $title,
                    'url' => $canonicalUrl,
                    'description' => $description,
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => 'Moncif Aissaoui',
                        'url' => $this->normalizeAbsoluteUrl(
                            $this->urlGenerator->generate('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL),
                        ),
                    ],
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Accueil',
                            'item' => $this->normalizeAbsoluteUrl(
                                $this->urlGenerator->generate('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL),
                            ),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Blog',
                            'item' => $canonicalUrl,
                        ],
                    ],
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'Blog',
                    'name' => 'Blog Moncif Aissaoui',
                    'url' => $canonicalUrl,
                    'description' => $description,
                    'publisher' => [
                        '@type' => 'Person',
                        'name' => 'Moncif Aissaoui',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function forBlogPost(HomePage $page, BlogPost $post): array
    {
        $canonicalUrl = $post->getCanonicalUrl()
            ?? $this->normalizeAbsoluteUrl($this->urlGenerator->generate('app_blog_show', [
                'slug' => $post->getSlug(),
            ], UrlGeneratorInterface::ABSOLUTE_URL));
        $ogImageUrl = $this->resolveUploadUrl($post->getFeaturedImagePath(), 'uploads/blog')
            ?? $this->resolveUploadUrl($page->getHeroImageLightPath(), 'uploads/homepage')
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('uploads/homepage/hero-1775224541.png'));
        $faviconUrl = $this->resolveUploadUrl($page->getBrandLogoPath(), 'uploads/branding')
            ?? $ogImageUrl
            ?? $this->normalizeAbsoluteUrl($this->packages->getUrl('favicon.svg'));
        $title = $post->getSeoTitle() ?? $post->getTitle() . ' | Moncif Aissaoui';
        $description = $post->getMetaDescription() ?? $post->getExcerpt();
        $robots = $post->isNoIndex()
            ? 'noindex,nofollow'
            : 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';

        return [
            'title' => $title,
            'meta_description' => $description,
            'canonical' => $canonicalUrl,
            'favicon' => $faviconUrl,
            'robots' => $robots,
            'og_type' => 'article',
            'og_title' => $post->getOgTitle() ?? $title,
            'og_description' => $post->getOgDescription() ?? $description,
            'og_image' => $ogImageUrl,
            'og_image_width' => '1600',
            'og_image_height' => '900',
            'og_image_alt' => $post->getTitle(),
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $post->getOgTitle() ?? $title,
            'twitter_description' => $post->getOgDescription() ?? $description,
            'twitter_image' => $ogImageUrl,
            'preload_image' => $ogImageUrl,
            'structured_data' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'Article',
                    'headline' => $post->getTitle(),
                    'description' => $description,
                    'image' => $ogImageUrl,
                    'datePublished' => $post->getPublishedAt()?->format(DATE_ATOM),
                    'dateModified' => $post->getUpdatedAt()->format(DATE_ATOM),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $post->getAuthorName(),
                    ],
                    'publisher' => [
                        '@type' => 'Person',
                        'name' => 'Moncif Aissaoui',
                    ],
                    'mainEntityOfPage' => [
                        '@type' => 'WebPage',
                        '@id' => $canonicalUrl,
                    ],
                    'keywords' => array_map(
                        static fn ($tag): string => $tag->getName(),
                        $post->getTags()->toArray(),
                    ),
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Accueil',
                            'item' => $this->normalizeAbsoluteUrl(
                                $this->urlGenerator->generate('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL),
                            ),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Blog',
                            'item' => $this->normalizeAbsoluteUrl(
                                $this->urlGenerator->generate('app_blog_teaser', [], UrlGeneratorInterface::ABSOLUTE_URL),
                            ),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $post->getTitle(),
                            'item' => $canonicalUrl,
                        ],
                    ],
                ],
            ],
        ];
    }

    private function resolveUploadUrl(?string $path, string $prefix): ?string
    {
        if (null === $path || '' === trim($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $this->normalizeAbsoluteUrl($path);
        }

        $assetPath = str_starts_with($path, '/')
            ? ltrim($path, '/')
            : sprintf('%s/%s', trim($prefix, '/'), ltrim($path, '/'));

        return $this->normalizeAbsoluteUrl($this->packages->getUrl($assetPath));
    }

    private function normalizeAbsoluteUrl(string $url): string
    {
        $baseUrl = rtrim($this->siteUrl, '/');

        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            return $this->forcePublicHttps($baseUrl . '/' . ltrim($url, '/'));
        }

        $parsedBaseUrl = parse_url($baseUrl);
        $parsedUrl = parse_url($url);

        if (!\is_array($parsedBaseUrl) || !\is_array($parsedUrl)) {
            return $this->forcePublicHttps($url);
        }

        if (($parsedBaseUrl['host'] ?? null) !== ($parsedUrl['host'] ?? null)) {
            return $this->forcePublicHttps($url);
        }

        $scheme = $parsedBaseUrl['scheme'] ?? null;

        if (null === $scheme || ($parsedUrl['scheme'] ?? null) === $scheme) {
            return $this->forcePublicHttps($url);
        }

        return $this->forcePublicHttps(preg_replace('#^https?://#', $scheme . '://', $url) ?? $url);
    }

    private function forcePublicHttps(string $url): string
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
