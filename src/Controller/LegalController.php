<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\HomePageProvider;
use App\Service\Seo\SeoViewModelFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LegalController extends AbstractController
{
    #[Route('/mentions-legales', name: 'app_legal_notices', methods: ['GET'])]
    public function legalNotices(
        HomePageProvider $homePageProvider,
        SeoViewModelFactory $seoViewModelFactory,
    ): Response {
        $page = $homePageProvider->getCurrent();

        return $this->render('legal/notices.html.twig', [
            'page' => $page,
            'seo' => $seoViewModelFactory->forContentPage(
                $page,
                'Mentions légales | Moncif Aissaoui',
                'Informations légales du site lemoncef.fr : éditeur, hébergeur, propriété intellectuelle et conditions générales d’usage.',
                'app_legal_notices',
            ),
        ]);
    }

    #[Route('/politique-confidentialite', name: 'app_privacy_policy', methods: ['GET'])]
    public function privacyPolicy(
        HomePageProvider $homePageProvider,
        SeoViewModelFactory $seoViewModelFactory,
    ): Response {
        $page = $homePageProvider->getCurrent();

        return $this->render('legal/privacy.html.twig', [
            'page' => $page,
            'seo' => $seoViewModelFactory->forContentPage(
                $page,
                'Politique de confidentialité | Moncif Aissaoui',
                'Politique de confidentialité du site lemoncef.fr : données collectées, finalités, durées de conservation, droits RGPD et contact.',
                'app_privacy_policy',
            ),
        ]);
    }
}
