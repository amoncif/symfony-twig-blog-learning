<?php

declare(strict_types=1);

namespace App\Service;

use App\Form\Model\ContactRequestData;
use App\Repository\ContactRequestRepository;
use Symfony\Component\HttpFoundation\Request;

final class ContactRequestSpamGuard
{
    public function __construct(
        private readonly ContactRequestRepository $contactRequestRepository,
    ) {
    }

    public function getBlockingReason(ContactRequestData $data, Request $request): ?string
    {
        if (trim((string) $data->website) !== '') {
            return 'Le message a été bloqué automatiquement.';
        }

        $elapsedSeconds = time() - $data->startedAt;

        if ($data->startedAt <= 0 || $elapsedSeconds < 4) {
            return 'Le formulaire a été envoyé trop vite. Réessayez dans quelques secondes.';
        }

        $ipAddress = $request->getClientIp();

        if ($ipAddress !== null && $this->contactRequestRepository->countRecentSubmissions($ipAddress) >= 3) {
            return 'Trop de messages ont été envoyés depuis cette connexion. Réessayez un peu plus tard.';
        }

        return null;
    }
}
