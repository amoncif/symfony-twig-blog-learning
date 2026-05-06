<?php

declare(strict_types=1);

namespace App\Controller;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HealthController
{
    #[Route('/healthz', name: 'app_healthz', methods: ['GET'])]
    public function __invoke(Connection $connection): JsonResponse
    {
        try {
            $connection->fetchOne('SELECT 1');
        } catch (Exception) {
            $response = new JsonResponse([
                'status' => 'error',
                'checks' => [
                    'database' => 'down',
                ],
            ], Response::HTTP_SERVICE_UNAVAILABLE);
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

            return $response;
        }

        $response = new JsonResponse([
            'status' => 'ok',
            'checks' => [
                'database' => 'up',
            ],
        ]);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
