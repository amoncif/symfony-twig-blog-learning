<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\ContactRequest;
use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ContactRequestFlowTest extends WebTestCase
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

        $entityManager->persist($homePage);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testValidContactSubmissionCreatesRequest(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $form = $crawler->filter('form.resume-contact-form')->form([
            'contact_request[fullName]' => 'Moncif Aissaoui',
            'contact_request[email]' => 'moncif@example.com',
            'contact_request[company]' => 'LeMoncef',
            'contact_request[phone]' => '0600000000',
            'contact_request[message]' => 'Bonjour, je cherche une refonte backend Symfony avec un petit back-office métier.',
            'contact_request[startedAt]' => (string) (time() - 10),
            'contact_request[website]' => '',
        ]);

        $client->submit($form);

        self::assertResponseRedirects('/#contact');
        $client->followRedirect();
        self::assertSelectorTextContains('.resume-contact-form__alert--success', 'Votre message est bien parti.');

        /** @var EntityManagerInterface $entityManager */
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $contactRequest = $entityManager->getRepository(ContactRequest::class)->findOneBy(['email' => 'moncif@example.com']);

        self::assertInstanceOf(ContactRequest::class, $contactRequest);
        self::assertSame('Moncif Aissaoui', $contactRequest->getFullName());
    }

    public function testContactQueryParameterOpensModalOnLoad(): void
    {
        $client = static::createClient();
        $client->request('GET', '/?contact=1');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-contact-modal-open-on-load-value="true"]');
    }

    public function testContactShortcutRedirectsToHomepageModal(): void
    {
        $client = static::createClient();
        $client->request('GET', '/contact');

        self::assertResponseRedirects('/?contact=1#contact');
    }

    public function testPhoneFieldIsOptional(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSame('Téléphone (optionnel)', trim((string) $crawler->filter('label[for="contact_request_phone"]')->text()));
        self::assertCount(0, $crawler->filter('input[name="contact_request[phone]"][required]'));
    }

    public function testSpamSubmissionIsBlocked(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $form = $crawler->filter('form.resume-contact-form')->form([
            'contact_request[fullName]' => 'Bot',
            'contact_request[email]' => 'bot@example.com',
            'contact_request[company]' => '',
            'contact_request[phone]' => '',
            'contact_request[message]' => 'Ceci est un message valide sur la forme mais envoyé avec le piège anti-spam rempli.',
            'contact_request[startedAt]' => (string) (time() - 10),
            'contact_request[website]' => 'https://spam.invalid',
        ]);

        $client->submit($form);

        self::assertResponseRedirects('/#contact');
        $client->followRedirect();
        self::assertSelectorTextContains('.resume-contact-form__alert--error', 'Le message a été bloqué automatiquement.');

        /** @var EntityManagerInterface $entityManager */
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $contactRequests = $entityManager->getRepository(ContactRequest::class)->findAll();

        self::assertCount(0, $contactRequests);
    }
}
