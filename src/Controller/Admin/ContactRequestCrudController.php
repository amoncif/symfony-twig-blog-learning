<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\ContactRequest;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class ContactRequestCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ContactRequest::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Demande de contact')
            ->setEntityLabelInPlural('Demandes de contact')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield DateTimeField::new('createdAt', 'Reçue le')->hideOnForm();
        yield TextField::new('fullName', 'Nom');
        yield EmailField::new('email', 'E-mail');
        yield TextField::new('company', 'Société')->hideOnIndex();
        yield TextField::new('phone', 'Téléphone')->hideOnIndex();
        yield ChoiceField::new('status', 'Statut')
            ->setChoices([
                'Nouveau' => ContactRequest::STATUS_NEW,
                'Lu' => ContactRequest::STATUS_READ,
                'Spam' => ContactRequest::STATUS_SPAM,
            ]);
        yield TextareaField::new('message', 'Message')->hideOnIndex();
        yield TextField::new('ipAddress', 'Adresse IP')->hideOnIndex();
        yield TextareaField::new('userAgent', 'User-Agent')->hideOnIndex();
    }
}
