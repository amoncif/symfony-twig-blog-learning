<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\BlogTag;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class BlogTagCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BlogTag::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Tag blog')
            ->setEntityLabelInPlural('Tags blog')
            ->setDefaultSort(['name' => 'ASC'])
            ->setSearchFields(['name', 'slug'])
            ->setPageTitle(Crud::PAGE_INDEX, 'Tags du blog')
            ->setPageTitle(Crud::PAGE_NEW, 'Nouveau tag')
            ->setPageTitle(
                Crud::PAGE_EDIT,
                static fn (BlogTag $tag): string => sprintf('Modifier le tag « %s »', $tag->getName()),
            );
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name', 'Nom')->setColumns(6);
        yield SlugField::new('slug', 'Slug')->setTargetFieldName('name')->setColumns(6);
        yield IntegerField::new('postsCount', 'Articles')->onlyOnIndex();
    }
}
