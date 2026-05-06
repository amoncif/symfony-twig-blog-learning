<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\AdminUser;
use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdminOperationsPagesTest extends WebTestCase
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

        $admin = (new AdminUser())->setEmail('admin@lemoncef.fr');
        /** @var UserPasswordHasherInterface $hasher */
        $hasher = $container->get(UserPasswordHasherInterface::class);
        $admin->setPassword($hasher->hashPassword($admin, 'ChangeMe123!'));

        $entityManager->persist($homePage);
        $entityManager->persist($admin);
        $entityManager->flush();

        $logFile = sprintf('%s/var/log/test.log', $container->getParameter('kernel.project_dir'));
        file_put_contents($logFile, json_encode([
            'message' => 'Test error',
            'context' => ['route' => '/admin'],
            'level' => 400,
            'level_name' => 'ERROR',
            'channel' => 'app',
            'datetime' => '2026-04-03T18:00:00+00:00',
            'extra' => [],
        ]) . PHP_EOL);

        self::ensureKernelShutdown();
    }

    public function testAdminOperationsPagesRender(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $admin = $container->get(EntityManagerInterface::class)
            ->getRepository(AdminUser::class)
            ->findOneBy(['email' => 'admin@lemoncef.fr']);

        self::assertInstanceOf(AdminUser::class, $admin);
        $client->loginUser($admin);

        $client->request('GET', '/admin/operations/supervision');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Supervision VPS');

        $client->request('GET', '/admin/operations/logs');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Test error', $client->getResponse()->getContent());
    }
}
