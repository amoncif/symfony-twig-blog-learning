<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Entity\NavigationLog;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final readonly class NavigationLoggerSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 0],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        if (!\in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return;
        }

        if ($request->isXmlHttpRequest()) {
            return;
        }

        $routeName = (string) $request->attributes->get('_route', '');

        if (!$this->shouldLogRoute($routeName)) {
            return;
        }

        $userAgent = $request->headers->get('User-Agent');

        if ($this->looksLikeBot($userAgent)) {
            return;
        }

        $log = (new NavigationLog())
            ->setPageLabel($this->resolvePageLabel($routeName))
            ->setRouteName($routeName)
            ->setPath($request->getPathInfo())
            ->setMethod($request->getMethod())
            ->setDeviceType($this->resolveDeviceType($userAgent))
            ->setIpAddress($request->getClientIp())
            ->setReferrerUrl($request->headers->get('referer'))
            ->setUserAgent($userAgent);

        $this->entityManager->persist($log);
        $this->entityManager->flush();
    }

    private function shouldLogRoute(string $routeName): bool
    {
        return \in_array($routeName, [
            'app_home',
            'app_blog_teaser',
            'app_blog_show',
        ], true);
    }

    private function resolvePageLabel(string $routeName): string
    {
        return match ($routeName) {
            'app_home' => 'Accueil',
            'app_blog_teaser' => 'Blog',
            'app_blog_show' => 'Article de blog',
            default => $routeName,
        };
    }

    private function resolveDeviceType(?string $userAgent): string
    {
        $userAgent = mb_strtolower($userAgent ?? '');

        if ($userAgent === '') {
            return 'inconnu';
        }

        if (preg_match('/ipad|tablet/', $userAgent) === 1) {
            return 'tablette';
        }

        if (preg_match('/iphone|android|mobile/', $userAgent) === 1) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function looksLikeBot(?string $userAgent): bool
    {
        if ($userAgent === null || trim($userAgent) === '') {
            return false;
        }

        return preg_match('/bot|crawl|spider|slurp|preview|headless|monitor/i', $userAgent) === 1;
    }
}
