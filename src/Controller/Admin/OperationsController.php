<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\Admin\ApplicationLogReader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/admin/operations')]
final class OperationsController extends AbstractController
{
    #[Route('/supervision', name: 'admin_supervision', methods: ['GET'])]
    public function supervision(): Response
    {
        return $this->render('admin/operations/supervision.html.twig', [
            'page_title' => 'Supervision VPS',
            'netdataLocalUrl' => 'http://127.0.0.1:19999',
            'uptimeKumaLocalUrl' => 'http://127.0.0.1:3001',
            'healthzUrl' => $this->generateUrl('app_healthz', [], UrlGeneratorInterface::ABSOLUTE_URL),
            'publicChecks' => [
                'https://lemoncef.fr/',
                'https://lemoncef.fr/admin/login',
                'https://lemoncef.fr/healthz',
            ],
        ]);
    }

    #[Route('/logs', name: 'admin_application_logs', methods: ['GET'])]
    public function logs(Request $request, ApplicationLogReader $applicationLogReader): Response
    {
        $level = (string) $request->query->get('level', 'all');
        $allowedLevels = ['all', 'critical', 'error', 'warning', 'notice', 'info', 'debug', 'other'];

        if (!\in_array($level, $allowedLevels, true)) {
            $level = 'all';
        }

        return $this->render('admin/operations/logs.html.twig', [
            'page_title' => 'Logs applicatifs',
            'logView' => $applicationLogReader->read($this->getParameter('kernel.environment'), $level),
            'levels' => $allowedLevels,
        ]);
    }
}
