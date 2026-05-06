<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\ContactRequest;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

final class ContactRequestNotifier
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly LoggerInterface $logger,
        private readonly string $contactRecipientEmail,
        private readonly string $mailerFromEmail,
    ) {
    }

    public function notify(ContactRequest $contactRequest): void
    {
        $companyLine = $contactRequest->getCompany() !== null && $contactRequest->getCompany() !== ''
            ? sprintf("Société : %s\n", $contactRequest->getCompany())
            : '';
        $phoneLine = $contactRequest->getPhone() !== null && $contactRequest->getPhone() !== ''
            ? sprintf("Téléphone : %s\n", $contactRequest->getPhone())
            : '';

        $email = (new Email())
            ->from(new Address($this->mailerFromEmail, 'Moncif Aissaoui'))
            ->sender($this->mailerFromEmail)
            ->returnPath($this->mailerFromEmail)
            ->to($this->contactRecipientEmail)
            ->replyTo(new Address($contactRequest->getEmail(), $contactRequest->getFullName()))
            ->subject(sprintf('Nouveau message portfolio : %s', $contactRequest->getFullName()))
            ->text(
                sprintf(
                    "Nouveau message depuis lemoncef.fr\n\nNom : %s\nE-mail : %s\n%s%sDate : %s\nIP : %s\nUser-Agent : %s\nStatut : %s\n\nMessage :\n%s\n",
                    $contactRequest->getFullName(),
                    $contactRequest->getEmail(),
                    $companyLine,
                    $phoneLine,
                    $contactRequest->getCreatedAt()->format('d/m/Y H:i'),
                    $contactRequest->getIpAddress() ?? 'n/a',
                    $contactRequest->getUserAgent() ?? 'n/a',
                    $contactRequest->getStatus(),
                    $contactRequest->getMessage(),
                ),
            )
            ->html(
                sprintf(
                    '<h2>Nouveau message depuis lemoncef.fr</h2><table cellpadding="0" cellspacing="0" border="0"><tr><td><strong>Nom</strong></td><td style="padding-left:12px;">%s</td></tr><tr><td><strong>E-mail</strong></td><td style="padding-left:12px;">%s</td></tr><tr><td><strong>Société</strong></td><td style="padding-left:12px;">%s</td></tr><tr><td><strong>Téléphone</strong></td><td style="padding-left:12px;">%s</td></tr><tr><td><strong>Date</strong></td><td style="padding-left:12px;">%s</td></tr><tr><td><strong>IP</strong></td><td style="padding-left:12px;">%s</td></tr><tr><td><strong>User-Agent</strong></td><td style="padding-left:12px;">%s</td></tr><tr><td><strong>Statut</strong></td><td style="padding-left:12px;">%s</td></tr></table><hr><p><strong>Message</strong></p><p>%s</p>',
                    htmlspecialchars($contactRequest->getFullName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    htmlspecialchars($contactRequest->getEmail(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    htmlspecialchars($contactRequest->getCompany() ?? 'n/a', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    htmlspecialchars($contactRequest->getPhone() ?? 'n/a', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    htmlspecialchars($contactRequest->getCreatedAt()->format('d/m/Y H:i'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    htmlspecialchars($contactRequest->getIpAddress() ?? 'n/a', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    htmlspecialchars($contactRequest->getUserAgent() ?? 'n/a', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    htmlspecialchars($contactRequest->getStatus(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    nl2br(htmlspecialchars($contactRequest->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')),
                ),
            )
        ;

        try {
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $exception) {
            $this->logger->warning('Contact request notification could not be sent.', [
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
