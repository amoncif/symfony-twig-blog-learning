<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HealthzTest extends WebTestCase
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

        $entityManager->persist($homePage);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testHealthzReturnsOk(): void
    {
        $client = static::createClient();
        $client->request('GET', '/healthz');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('content-type', 'application/json');
        self::assertResponseHeaderSame('x-robots-tag', 'noindex, nofollow');
        self::assertJsonStringEqualsJsonString(
            '{"status":"ok","checks":{"database":"up"}}',
            $client->getResponse()->getContent() ?: '',
        );
    }
}
