<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\ContactRequest;
use App\Form\ContactRequestType;
use App\Form\Model\ContactRequestData;
use App\Service\ContactRequestNotifier;
use App\Service\ContactRequestSpamGuard;
use App\Service\HomePageProvider;
use App\Service\Seo\SeoViewModelFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/contact', name: 'app_contact_redirect', methods: ['GET'])]
    public function contactRedirect(): RedirectResponse
    {
        return $this->redirect($this->generateUrl('app_home') . '?contact=1#contact', Response::HTTP_MOVED_PERMANENTLY);
    }

    #[Route('/', name: 'app_home', methods: ['GET', 'POST'])]
    public function __invoke(
        Request $request,
        HomePageProvider $homePageProvider,
        EntityManagerInterface $entityManager,
        ContactRequestSpamGuard $spamGuard,
        ContactRequestNotifier $notifier,
        SeoViewModelFactory $seoViewModelFactory,
    ): Response
    {
        if ($request->hasSession()) {
            $request->getSession()->start();
        }

        $page = $homePageProvider->getCurrent();
        $contactRequestData = new ContactRequestData();
        $contactRequestData->startedAt = time();

        $form = $this->createForm(ContactRequestType::class, $contactRequestData, [
            'action' => $this->generateUrl('app_home') . '#contact',
            'attr' => [
                'class' => 'resume-contact-form',
                'data-turbo' => 'false',
                'novalidate' => 'novalidate',
            ],
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $blockingReason = $spamGuard->getBlockingReason($contactRequestData, $request);

            if ($blockingReason !== null) {
                $this->addFlash('contact_error', $blockingReason);

                return $this->redirect($this->generateUrl('app_home') . '#contact');
            }

            $contactRequest = (new ContactRequest())
                ->setFullName($contactRequestData->fullName)
                ->setEmail($contactRequestData->email)
                ->setCompany($contactRequestData->company)
                ->setPhone($contactRequestData->phone)
                ->setMessage($contactRequestData->message)
                ->setIpAddress($request->getClientIp())
                ->setUserAgent($request->headers->get('User-Agent'));

            $entityManager->persist($contactRequest);
            $entityManager->flush();

            $notifier->notify($contactRequest);

            $this->addFlash('contact_success', 'Votre message est bien parti. Je vous répondrai dès que possible.');

            return $this->redirect($this->generateUrl('app_home') . '#contact');
        }

        return $this->render('home/index.html.twig', [
            'page' => $page,
            'contactForm' => $form->createView(),
            'openContactModal' => $request->query->getBoolean('contact'),
            'seo' => $seoViewModelFactory->forHomePage($page),
        ]);
    }

}
