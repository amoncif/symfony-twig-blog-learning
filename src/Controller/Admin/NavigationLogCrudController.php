<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\NavigationLog;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class NavigationLogCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return NavigationLog::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Log de navigation')
            ->setEntityLabelInPlural('Logs de navigation')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->disable(Action::NEW, Action::EDIT, Action::DELETE)
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield DateTimeField::new('createdAt', 'Visite le')->hideOnForm();
        yield TextField::new('pageLabel', 'Page');
        yield TextField::new('path', 'Chemin');
        yield TextField::new('routeName', 'Route')->hideOnIndex();
        yield TextField::new('method', 'Méthode')->hideOnDetail();
        yield TextField::new('deviceType', 'Appareil');
        yield TextField::new('ipAddress', 'Adresse IP')->hideOnIndex();
        yield TextField::new('referrerUrl', 'Referrer')->hideOnIndex();
        yield TextField::new('userAgent', 'User-Agent')->hideOnIndex();
    }
}
