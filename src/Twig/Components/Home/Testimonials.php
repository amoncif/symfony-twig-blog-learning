<?php

declare(strict_types=1);

namespace App\Twig\Components\Home;

use App\Entity\HomePage;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(name: 'Home:Testimonials')]
final class Testimonials
{
    public HomePage $page;
}
