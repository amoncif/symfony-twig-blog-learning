<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\HomePage;
use App\Service\HomePageContentFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:homepage:reset-content',
    description: 'Replace the homepage content with the default resume template data.',
)]
final class ResetHomepageContentCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly HomePageContentFactory $homePageContentFactory,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        foreach ($this->entityManager->getRepository(HomePage::class)->findAll() as $homePage) {
            $this->entityManager->remove($homePage);
        }

        $this->entityManager->persist($this->homePageContentFactory->createDefaultHomepage());
        $this->entityManager->flush();

        $io->success('Homepage content has been reset to the default theme content.');

        return Command::SUCCESS;
    }
}
