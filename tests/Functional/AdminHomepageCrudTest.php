<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\AdminUser;
use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdminHomepageCrudTest extends WebTestCase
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

        /** @var UserPasswordHasherInterface $passwordHasher */
        $passwordHasher = $container->get(UserPasswordHasherInterface::class);

        $admin = (new AdminUser())
            ->setEmail('admin@lemoncef.fr')
            ->setRoles(['ROLE_ADMIN']);

        $admin->setPassword($passwordHasher->hashPassword($admin, 'ChangeMe123!'));
        $entityManager->persist($admin);

        $homePage = (new HomePage())
            ->setBrandName('Moncif')
            ->setBrandLine('Aissaoui')
            ->setHeroGreeting('Bonjour')
            ->setHeroTitle('Moncif Aissaoui')
            ->setHeroRole('Développeur PHP senior')
            ->setHeroLocation('Basé en France')
            ->setHeroDescription('Description')
            ->setHeroPrimaryCtaLabel('Contact')
            ->setHeroPrimaryCtaUrl('#contact')
            ->setHeroSecondaryCtaLabel('CV')
            ->setHeroSecondaryCtaUrl('#resume')
            ->setSocialHeading('Réseaux')
            ->setHeroImageLightPath('hero-photo.png')
            ->setHeroImageDarkPath('hero-photo.png')
            ->setAboutImagePath('about-photo.png')
            ->setAboutTitle('À propos')
            ->setAboutContent('Contenu')
            ->setAboutVideoUrl('https://example.com')
            ->setResumeDownloadLabel('Télécharger')
            ->setResumeDownloadPath('#')
            ->setTestimonialTitle('Avis')
            ->setTestimonialIntro('Intro')
            ->setEducationTitle('Formation')
            ->setExperienceTitle('Expérience')
            ->setSkillsTitle('Compétences')
            ->setInterestsTitle('Intérêts')
            ->setStatisticsTitle('Stats')
            ->setWorkPhasesTitle('Méthode')
            ->setProjectsTitle('Projets')
            ->setProjectsIntro('Intro projets')
            ->setCtaTitle('CTA')
            ->setCtaDescription('Description CTA')
            ->setCtaButtonLabel('Écrire')
            ->setCtaButtonUrl('#contact')
            ->setFooterCopyright('© Moncif');

        $entityManager->persist($homePage);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testAdminHomepageEditPageLoads(): void
    {
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        /** @var AdminUser $admin */
        $admin = $entityManager->getRepository(AdminUser::class)->findOneBy(['email' => 'admin@lemoncef.fr']);
        /** @var HomePage $homePage */
        $homePage = $entityManager->getRepository(HomePage::class)->findOneBy([]);

        $client->loginUser($admin);
        $client->request('GET', sprintf('/admin/home-page/%d/edit', $homePage->getId()));

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form');
    }

    public function testAdminDashboardLoadsForAuthenticatedUser(): void
    {
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        /** @var AdminUser $admin */
        $admin = $entityManager->getRepository(AdminUser::class)->findOneBy(['email' => 'admin@lemoncef.fr']);
        /** @var HomePage $homePage */
        $homePage = $entityManager->getRepository(HomePage::class)->findOneBy([]);

        $client->loginUser($admin);
        $client->request('GET', '/admin');

        self::assertResponseRedirects(sprintf('/admin/home-page/%d/edit', $homePage->getId()));

        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form');
    }

    public function testAdminLoginFormAuthenticatesAndRedirectsToDashboard(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/admin/login');

        self::assertResponseIsSuccessful();

        $client->submitForm('Se connecter', [
            '_username' => 'admin@lemoncef.fr',
            '_password' => 'ChangeMe123!',
        ]);

        self::assertResponseRedirects('/admin');
    }

    public function testAdminHomepageCanBeUpdated(): void
    {
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        /** @var AdminUser $admin */
        $admin = $entityManager->getRepository(AdminUser::class)->findOneBy(['email' => 'admin@lemoncef.fr']);
        /** @var HomePage $homePage */
        $homePage = $entityManager->getRepository(HomePage::class)->findOneBy([]);

        $client->loginUser($admin);
        $crawler = $client->request('GET', sprintf('/admin/home-page/%d/edit', $homePage->getId()));

        self::assertResponseIsSuccessful();

        $form = $crawler->filter('button.action-saveAndReturn')->form();
        $form['HomePage[heroTitle]'] = 'Titre admin modifié';

        $client->submit($form);

        self::assertResponseRedirects();

        $entityManager->clear();
        /** @var HomePage $updatedHomePage */
        $updatedHomePage = $entityManager->getRepository(HomePage::class)->find($homePage->getId());

        self::assertSame('Titre admin modifié', $updatedHomePage->getHeroTitle());
    }

    public function testRemovedOptionalFieldsNoLongerBlockEdition(): void
    {
        $client = static::createClient();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        /** @var AdminUser $admin */
        $admin = $entityManager->getRepository(AdminUser::class)->findOneBy(['email' => 'admin@lemoncef.fr']);
        /** @var HomePage $homePage */
        $homePage = $entityManager->getRepository(HomePage::class)->findOneBy([]);

        $homePage->setAboutVideoUrl('');
        $entityManager->flush();

        $client->loginUser($admin);
        $client->request('GET', sprintf('/admin/home-page/%d/edit', $homePage->getId()));

        self::assertResponseIsSuccessful();
        self::assertSelectorNotExists('input[name="HomePage[aboutVideoUrl]"]');
    }
}
