<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\HomePage;
use App\Repository\NavigationLogRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class NavigationLogTest extends WebTestCase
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
            ->setHeroGreeting('Bonjour')
            ->setHeroTitle('Moncif Aissaoui')
            ->setHeroRole('Développeur PHP senior')
            ->setHeroLocation('Basé en France')
            ->setHeroDescription('Base de test')
            ->setHeroPrimaryCtaLabel('Contact')
            ->setHeroPrimaryCtaUrl('#contact')
            ->setHeroSecondaryCtaLabel('Parcours')
            ->setHeroSecondaryCtaUrl('#resume')
            ->setHeroImageLightPath('hero-photo.png')
            ->setHeroImageDarkPath('hero-photo.png')
            ->setAboutImagePath('about-photo.png')
            ->setAboutTitle('Titre')
            ->setAboutContent('Contenu')
            ->setResumeDownloadLabel('Télécharger le CV')
            ->setResumeDownloadPath('#')
            ->setTestimonialTitle('Avis')
            ->setTestimonialIntro('Intro')
            ->setEducationTitle('Formation')
            ->setExperienceTitle('Expérience')
            ->setSkillsTitle('Compétences')
            ->setInterestsTitle('Centres d’intérêt')
            ->setStatisticsTitle('Statistiques')
            ->setWorkPhasesTitle('Méthode')
            ->setProjectsTitle('Projets')
            ->setProjectsIntro('Intro projets')
            ->setCtaTitle('Parlons-en')
            ->setCtaButtonLabel('Contact')
            ->setCtaButtonUrl('#contact')
            ->setFooterCopyright('© Moncif Aissaoui');

        $category = (new BlogCategory())
            ->setName('Présentation')
            ->setSlug('presentation')
            ->setDescription('Présentation du parcours.')
            ->setSortOrder(1);

        $post = (new BlogPost())
            ->setTitle('Qui je suis, ce que je fais et pourquoi ce site existe')
            ->setSlug('moncif-aissaoui-developpeur-php-freelance')
            ->setExcerpt('Présentation claire du parcours et de la manière de travailler.')
            ->setContent('<p>Contenu article.</p>')
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-04-04 10:00:00'))
            ->setReadingTime(8)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($category);

        $entityManager->persist($homePage);
        $entityManager->persist($category);
        $entityManager->persist($post);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testPublicNavigationIsLogged(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', server: [
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_0)',
            'HTTP_REFERER' => 'https://google.com',
        ]);
        $client->request('GET', '/blog', server: [
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X)',
        ]);
        $client->request('GET', '/blog/moncif-aissaoui-developpeur-php-freelance', server: [
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Linux; Android 15; Pixel 9)',
        ]);

        /** @var NavigationLogRepository $repository */
        $repository = static::getContainer()->get(NavigationLogRepository::class);
        $logs = $repository->findBy([], ['createdAt' => 'ASC']);

        self::assertCount(3, $logs);
        self::assertSame('Accueil', $logs[0]->getPageLabel());
        self::assertSame('desktop', $logs[0]->getDeviceType());
        self::assertSame('https://google.com', $logs[0]->getReferrerUrl());
        self::assertSame('Blog', $logs[1]->getPageLabel());
        self::assertSame('mobile', $logs[1]->getDeviceType());
        self::assertSame('Article de blog', $logs[2]->getPageLabel());
        self::assertSame('mobile', $logs[2]->getDeviceType());
    }
}
