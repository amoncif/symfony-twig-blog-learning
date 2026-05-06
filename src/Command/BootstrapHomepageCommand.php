<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\AdminUser;
use App\Entity\HomePage;
use App\Service\BlogContentFactory;
use App\Service\HomePageContentFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:homepage:bootstrap',
    description: 'Initialise le contenu de base de la homepage et le compte admin si nécessaire.',
)]
final class BootstrapHomepageCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly HomePageContentFactory $homePageContentFactory,
        private readonly BlogContentFactory $blogContentFactory,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly string $adminEmail,
        private readonly string $adminPassword,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $this->createAdminIfNeeded($io);
        $this->createHomepageIfNeeded($io);
        $this->createBlogIfNeeded($io);

        $this->entityManager->flush();
        $io->success('Bootstrap homepage terminé.');

        return Command::SUCCESS;
    }

    private function createAdminIfNeeded(SymfonyStyle $io): void
    {
        $adminRepository = $this->entityManager->getRepository(AdminUser::class);
        $existingAdmin = $adminRepository->findOneBy(['email' => mb_strtolower($this->adminEmail)]);

        if ($existingAdmin instanceof AdminUser) {
            $existingAdmin->setRoles(['ROLE_ADMIN']);

            if (!$this->passwordHasher->isPasswordValid($existingAdmin, $this->adminPassword)) {
                $existingAdmin->setPassword($this->passwordHasher->hashPassword($existingAdmin, $this->adminPassword));
                $io->text(sprintf('Mot de passe admin synchronisé pour %s.', $this->adminEmail));
            } else {
                $io->text('Compte admin déjà présent.');
            }

            return;
        }

        $admin = (new AdminUser())
            ->setEmail($this->adminEmail)
            ->setRoles(['ROLE_ADMIN']);

        $admin->setPassword($this->passwordHasher->hashPassword($admin, $this->adminPassword));

        $this->entityManager->persist($admin);
        $io->text(sprintf('Compte admin créé pour %s.', $this->adminEmail));
    }

    private function createHomepageIfNeeded(SymfonyStyle $io): void
    {
        $homePageRepository = $this->entityManager->getRepository(HomePage::class);
        $existingHomePage = $homePageRepository->findOneBy([]);

        if ($existingHomePage instanceof HomePage) {
            if ($this->shouldRefreshLegacyHomepage($existingHomePage)) {
                $this->homePageContentFactory->applyDefaultContent($existingHomePage);
                $io->text('Homepage synchronisée avec le contenu français par défaut.');
            } elseif ($this->homePageContentFactory->synchronizeManagedDefaults($existingHomePage)) {
                $io->text('Homepage synchronisée avec les médias et libellés mis à jour.');
            } else {
                $io->text('Homepage déjà présente.');
            }

            return;
        }

        $this->entityManager->persist($this->homePageContentFactory->createDefaultHomepage());
        $io->text('Contenu initial de la homepage créé.');
    }

    private function shouldRefreshLegacyHomepage(HomePage $homePage): bool
    {
        $legacyMarkers = [
            'Hello welcome to my portfolio',
            'Bonjour, bienvenue sur mon portfolio',
            'Write Quotation',
            'Request A Quotes',
            'Clients Testimonials',
            'My Projects',
            'Download Resume',
            'I’m a senior PHP freelancer. I work on Symfony, Laravel, API Platform and WordPress projects that need a clean and durable technical base.',
            'I’m available for freelance work, let’s work together!',
            'Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae etiam malesuada.',
            'All content © Moncif Aissaoui and respective copyright holders.',
            'Interdum et malesuada fames ac ante ipsum primis in faucibus. Duis mattis neque varius.',
            '#',
            'user-1.png',
            'user-2.png',
            'user-3.png',
            'user-4.png',
            'Schematic Design',
            'Design Development',
            'Construction Documents',
            'Bidding',
            'Administration',
            'Travel',
            'Writing',
            'Reading',
            'Photography',
            'Volunteering',
            'Football',
        ];

        if (\in_array($homePage->getHeroGreeting(), $legacyMarkers, true)
            || \in_array($homePage->getHeroPrimaryCtaLabel(), $legacyMarkers, true)
            || \in_array($homePage->getTestimonialTitle(), $legacyMarkers, true)
            || \in_array($homePage->getResumeDownloadLabel(), $legacyMarkers, true)
            || \in_array($homePage->getResumeDownloadPath(), $legacyMarkers, true)
            || \in_array($homePage->getAboutTitle(), $legacyMarkers, true)) {
            return true;
        }

        $testimonialAvatars = array_map(
            static fn ($testimonial): string => $testimonial->getAvatarPath(),
            $homePage->getTestimonials()->toArray(),
        );

        foreach (['user-1.png', 'user-2.png', 'user-3.png', 'user-4.png'] as $legacyAvatar) {
            if (\in_array($legacyAvatar, $testimonialAvatars, true)) {
                return true;
            }
        }

        $projectTitles = array_map(
            static fn ($project): string => $project->getTitle(),
            $homePage->getProjects()->toArray(),
        );

        foreach ([
            'Symfony Business Platform',
            'API Platform Integration Hub',
            'WordPress Editorial Website',
            'Admin Dashboard for Operations',
            'Legacy PHP Refactor',
            'React Interface Connected to API',
        ] as $legacyProjectTitle) {
            if (\in_array($legacyProjectTitle, $projectTitles, true)) {
                return true;
            }
        }

        $interestLabels = array_map(
            static fn ($interest): string => $interest->getLabel(),
            $homePage->getInterests()->toArray(),
        );

        foreach (['Travel', 'Writing', 'Reading', 'Photography', 'Volunteering', 'Football'] as $legacyInterestLabel) {
            if (\in_array($legacyInterestLabel, $interestLabels, true)) {
                return true;
            }
        }

        return 'me-2-lite.png' === basename((string) $homePage->getHeroImageLightPath())
            || 'me-2-dark.png' === basename((string) $homePage->getHeroImageDarkPath())
            || 'about.png' === basename((string) $homePage->getAboutImagePath());
    }

    private function createBlogIfNeeded(SymfonyStyle $io): void
    {
        $createdArticles = $this->blogContentFactory->synchronizeEditorialArticles();

        if ($createdArticles > 0) {
            $io->text(sprintf('%d article(s) du blog créé(s) ou initialisé(s).', $createdArticles));

            return;
        }

        $io->text('Blog déjà synchronisé.');
    }
}
