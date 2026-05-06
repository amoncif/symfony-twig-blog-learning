<?php

declare(strict_types=1);

namespace App\Twig\Components\Home;

use App\Entity\HomePage;
use Symfony\Component\Form\FormView;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(name: 'Home:Cta')]
final class Cta
{
    public HomePage $page;
    public FormView $contactForm;
}
