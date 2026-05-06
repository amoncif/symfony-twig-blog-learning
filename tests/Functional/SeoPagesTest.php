<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SeoPagesTest extends WebTestCase
{
    protected function setUp(): void
    {
        self::ensureKernelShutdown();
        self::bootKernel();

        $container = static::getContainer();
        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        $metadata = $entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool = new SchemaTool($entityManager);

        if ($metadata !== []) {
            $schemaTool->dropSchema($metadata);
            $schemaTool->createSchema($metadata);
        }

        $homePage = (new HomePage())
            ->setBrandName('Moncif')
            ->setBrandLine('Aissaoui')
            ->setHeroGreeting('Bonjour, bienvenue sur mon site')
            ->setHeroTitle('Moncif Aissaoui')
            ->setHeroRole('Développeur PHP senior')
            ->setHeroLocation('Basé en France')
            ->setHeroDescription('Je conçois des applications web robustes et des interfaces administrables avec Symfony, Twig et React.')
            ->setHeroPrimaryCtaLabel('Discuter du projet')
            ->setHeroPrimaryCtaUrl('#contact')
            ->setHeroSecondaryCtaLabel('Voir le parcours')
            ->setHeroSecondaryCtaUrl('#resume')
            ->setSocialHeading('Réseaux')
            ->setHeroImageLightPath('hero-photo.png')
            ->setHeroImageDarkPath('hero-photo.png')
            ->setAboutImagePath('about-photo.png')
            ->setAboutTitle('Une base Symfony claire et simple à faire évoluer.')
            ->setAboutContent('Le projet reprend le template resume en composants Twig administrables.')
            ->setAboutVideoUrl('')
            ->setResumeDownloadLabel('Télécharger le CV')
            ->setResumeDownloadPath('#')
            ->setTestimonialTitle('Avis')
            ->setTestimonialIntro('Des contenus éditables viendront ensuite depuis l’administration.')
            ->setEducationTitle('Formation')
            ->setExperienceTitle('Expérience')
            ->setSkillsTitle('Compétences')
            ->setInterestsTitle('Centres d’intérêt')
            ->setStatisticsTitle('Statistiques projets')
            ->setWorkPhasesTitle('Méthode de travail')
            ->setProjectsTitle('Sélection de projets')
            ->setProjectsIntro('Cette section sert de base administrable.')
            ->setCtaTitle('Parlons de votre besoin quand vous serez prêt.')
            ->setCtaDescription('Je peux vous répondre sur un besoin de création, reprise d’existant ou maintenance.')
            ->setCtaButtonLabel('Envoyer la demande')
            ->setCtaButtonUrl('#contact')
            ->setFooterCopyright('© Moncif Aissaoui. Tous droits réservés.');

        $blogCategory = (new BlogCategory())
            ->setName('Présentation')
            ->setSlug('presentation')
            ->setDescription('Présentation du parcours et du positionnement.')
            ->setSortOrder(1);

        $blogPost = (new BlogPost())
            ->setTitle('Qui je suis, ce que je fais et pourquoi ce site existe')
            ->setSlug('moncif-aissaoui-developpeur-php-freelance')
            ->setExcerpt('Présentation claire du parcours et de la manière de travailler.')
            ->setContent('<p>Contenu article.</p>')
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-04-04 10:00:00'))
            ->setReadingTime(8)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($blogCategory);

        $entityManager->persist($homePage);
        $entityManager->persist($blogCategory);
        $entityManager->persist($blogPost);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testHomepageContainsSeoMarkup(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('link[rel="canonical"]');
        self::assertSelectorExists('meta[name="description"]');
        self::assertSelectorExists('meta[property="og:title"]');
        self::assertSelectorExists('meta[name="twitter:card"]');
        self::assertStringContainsString('application/ld+json', $client->getResponse()->getContent());
        self::assertSame('index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1', $crawler->filter('meta[name="robots"]')->attr('content'));
    }

    public function testRobotsTxtIsServed(): void
    {
        $client = static::createClient();
        $client->request('GET', '/robots.txt');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Sitemap:', $client->getResponse()->getContent());
        self::assertStringContainsString('Disallow: /admin', $client->getResponse()->getContent());
    }

    public function testSitemapXmlIsServed(): void
    {
        $client = static::createClient();
        $client->request('GET', '/sitemap.xml');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('<urlset', $client->getResponse()->getContent());
        self::assertStringContainsString('http://localhost/', $client->getResponse()->getContent());
        self::assertStringContainsString('http://localhost/blog', $client->getResponse()->getContent());
        self::assertStringContainsString('http://localhost/mentions-legales', $client->getResponse()->getContent());
        self::assertStringContainsString('http://localhost/politique-confidentialite', $client->getResponse()->getContent());
        self::assertStringContainsString('http://localhost/blog/moncif-aissaoui-developpeur-php-freelance', $client->getResponse()->getContent());
        self::assertStringContainsString('<lastmod>', $client->getResponse()->getContent());
    }

    public function testAdminLoginIsMarkedNoIndex(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/admin/login');

        self::assertResponseIsSuccessful();
        self::assertSame('noindex,nofollow', $crawler->filter('meta[name="robots"]')->attr('content'));
        self::assertResponseHeaderSame('x-robots-tag', 'noindex, nofollow');
    }

    public function testBlogTeaserContainsCanonicalAndStructuredData(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/blog');

        self::assertResponseIsSuccessful();
        self::assertSame('http://localhost/blog', $crawler->filter('link[rel="canonical"]')->attr('href'));
        self::assertStringContainsString('BreadcrumbList', $client->getResponse()->getContent());
    }

    public function testBlogArticleContainsCanonicalAndStructuredData(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/blog/moncif-aissaoui-developpeur-php-freelance');

        self::assertResponseIsSuccessful();
        self::assertSame(
            'http://localhost/blog/moncif-aissaoui-developpeur-php-freelance',
            $crawler->filter('link[rel="canonical"]')->attr('href'),
        );
        self::assertStringContainsString('"@type":"Article"', $client->getResponse()->getContent());
    }

    public function testLegalPagesContainCanonical(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/mentions-legales');
        self::assertResponseIsSuccessful();
        self::assertSame('http://localhost/mentions-legales', $crawler->filter('link[rel="canonical"]')->attr('href'));

        $crawler = $client->request('GET', '/politique-confidentialite');
        self::assertResponseIsSuccessful();
        self::assertSame('http://localhost/politique-confidentialite', $crawler->filter('link[rel="canonical"]')->attr('href'));
    }
}
