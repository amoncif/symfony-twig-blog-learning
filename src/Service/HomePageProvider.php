<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\HomePage;
use App\Repository\HomePageRepository;

final readonly class HomePageProvider
{
    public function __construct(private HomePageRepository $homePageRepository)
    {
    }

    public function getCurrent(): HomePage
    {
        return $this->homePageRepository->getHomepage();
    }
}
