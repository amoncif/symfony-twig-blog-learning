<?php

declare(strict_types=1);

namespace App\Form\Model;

use Symfony\Component\Validator\Constraints as Assert;

final class ContactRequestData
{
    #[Assert\NotBlank(message: 'Indiquez votre nom.')]
    #[Assert\Length(max: 120)]
    public string $fullName = '';

    #[Assert\NotBlank(message: 'Indiquez votre e-mail.')]
    #[Assert\Email(message: 'Saisissez une adresse e-mail valide.')]
    #[Assert\Length(max: 180)]
    public string $email = '';

    #[Assert\Length(max: 160)]
    public ?string $company = null;

    #[Assert\Length(max: 40)]
    public ?string $phone = null;

    #[Assert\NotBlank(message: 'Expliquez votre besoin en quelques lignes.')]
    #[Assert\Length(
        min: 20,
        max: 5000,
        minMessage: 'Ajoutez un peu plus de contexte pour que je puisse comprendre votre besoin.'
    )]
    public string $message = '';

    #[Assert\Positive]
    public int $startedAt = 0;

    #[Assert\Length(max: 255)]
    public ?string $website = null;
}
