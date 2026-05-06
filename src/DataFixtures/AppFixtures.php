<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\AdminUser;
use App\Service\HomePageContentFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly HomePageContentFactory $homePageContentFactory,
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = (new AdminUser())
            ->setEmail('admin@lemoncef.fr')
            ->setRoles(['ROLE_ADMIN']);

        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'ChangeMe123!'));

        $manager->persist($admin);

        $homePage = $this->homePageContentFactory->createDefaultHomepage();

        $manager->persist($homePage);
        $manager->flush();
    }
}
