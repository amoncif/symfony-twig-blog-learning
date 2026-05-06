<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\HomePage;
use App\Repository\HomePageRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
final class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly HomePageRepository $homePageRepository,
        private readonly AdminUrlGenerator $adminUrlGenerator,
    ) {
    }

    public function index(): Response
    {
        $homePage = $this->homePageRepository->findOneBy([]);

        if ($homePage instanceof HomePage) {
            $url = $this->adminUrlGenerator
                ->setController(HomePageCrudController::class)
                ->setAction('edit')
                ->setEntityId((string) $homePage->getId())
                ->generateUrl();

            return $this->redirect($url);
        }

        $url = $this->adminUrlGenerator
            ->setController(HomePageCrudController::class)
            ->setAction('new')
            ->generateUrl();

        return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('LeMoncef Portfolio Admin')
            ->generateRelativeUrls();
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::linkToUrl(
            'Page d’accueil',
            'fa fa-window-maximize',
            $this->buildHomepageManagementUrl(),
        );
        yield MenuItem::linkToUrl(
            'Demandes de contact',
            'fa fa-envelope',
            $this->adminUrlGenerator
                ->setController(ContactRequestCrudController::class)
                ->setAction(Crud::PAGE_INDEX)
                ->generateUrl(),
        );
        yield MenuItem::linkToUrl(
            'Logs de navigation',
            'fa fa-chart-line',
            $this->adminUrlGenerator
                ->setController(NavigationLogCrudController::class)
                ->setAction(Crud::PAGE_INDEX)
                ->generateUrl(),
        );
        yield MenuItem::section('Blog');
        yield MenuItem::linkToUrl(
            'Articles',
            'fa fa-newspaper',
            $this->buildCrudIndexUrl(BlogPostCrudController::class),
        );
        yield MenuItem::linkToUrl(
            'Catégories',
            'fa fa-folder-open',
            $this->buildCrudIndexUrl(BlogCategoryCrudController::class),
        );
        yield MenuItem::linkToUrl(
            'Tags',
            'fa fa-tags',
            $this->buildCrudIndexUrl(BlogTagCrudController::class),
        );
        yield MenuItem::section('Supervision');
        yield MenuItem::linkToRoute('Supervision VPS', 'fa fa-heartbeat', 'admin_supervision');
        yield MenuItem::linkToRoute('Logs applicatifs', 'fa fa-file-alt', 'admin_application_logs');
        yield MenuItem::linkToRoute('Voir le site', 'fa fa-globe', 'app_home');
        yield MenuItem::linkToLogout('Se déconnecter', 'fa fa-sign-out-alt');
    }

    private function buildHomepageManagementUrl(): string
    {
        $homePage = $this->homePageRepository->findOneBy([]);

        $urlGenerator = $this->adminUrlGenerator
            ->setController(HomePageCrudController::class);

        if ($homePage instanceof HomePage) {
            return $urlGenerator
                ->setAction(Crud::PAGE_EDIT)
                ->setEntityId((string) $homePage->getId())
                ->generateUrl();
        }

        return $urlGenerator
            ->setAction(Crud::PAGE_NEW)
            ->generateUrl();
    }

    private function buildCrudIndexUrl(string $controller): string
    {
        return $this->adminUrlGenerator
            ->setController($controller)
            ->setAction(Crud::PAGE_INDEX)
            ->generateUrl();
    }
}
