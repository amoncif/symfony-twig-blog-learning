<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\BlogCategory;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class BlogCategoryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BlogCategory::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Catégorie blog')
            ->setEntityLabelInPlural('Catégories blog')
            ->setDefaultSort(['sortOrder' => 'ASC', 'name' => 'ASC'])
            ->setSearchFields(['name', 'slug', 'description'])
            ->setPageTitle(Crud::PAGE_INDEX, 'Catégories du blog')
            ->setPageTitle(Crud::PAGE_NEW, 'Nouvelle catégorie')
            ->setPageTitle(
                Crud::PAGE_EDIT,
                static fn (BlogCategory $category): string => sprintf('Modifier la catégorie « %s »', $category->getName()),
            );
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name', 'Nom')->setColumns(6);
        yield SlugField::new('slug', 'Slug')->setTargetFieldName('name')->setColumns(6);
        yield TextareaField::new('description', 'Description')
            ->setNumOfRows(4)
            ->setColumns(12);
        yield IntegerField::new('sortOrder', 'Ordre')->setColumns(4);
        yield IntegerField::new('postsCount', 'Articles')->onlyOnIndex();
    }
}
