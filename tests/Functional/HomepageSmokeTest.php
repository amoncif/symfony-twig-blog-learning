<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomepageSmokeTest extends WebTestCase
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
            ->setHeroImageLightPath('hero-photo.png')
            ->setHeroImageDarkPath('hero-photo.png')
            ->setAboutImagePath('about-photo.png')
            ->setAboutTitle('Une base Symfony claire et simple à faire évoluer.')
            ->setAboutContent('Le projet reprend le template resume en composants Twig administrables.')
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
            ->setCtaButtonLabel('Me contacter')
            ->setCtaButtonUrl('#contact')
            ->setFooterCopyright('© Moncif Aissaoui. Tous droits réservés.');

        $entityManager->persist($homePage);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testHomepageRendersSuccessfully(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Moncif Aissaoui');
    }

    public function testAdminLoginPageRendersSuccessfully(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/login');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form');
        self::assertSelectorExists('input[name="_username"]');
    }
}
