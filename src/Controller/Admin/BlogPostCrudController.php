<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\BlogPost;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CodeEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use Symfony\Component\String\Slugger\SluggerInterface;

final class BlogPostCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return BlogPost::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Article')
            ->setEntityLabelInPlural('Articles')
            ->setDefaultSort(['publishedAt' => 'DESC', 'id' => 'DESC'])
            ->setSearchFields(['title', 'slug', 'excerpt', 'authorName', 'primaryCategory.name', 'tags.name'])
            ->setPaginatorPageSize(20)
            ->setPageTitle(Crud::PAGE_INDEX, 'Articles du blog')
            ->setPageTitle(Crud::PAGE_NEW, 'Nouvel article')
            ->setPageTitle(
                Crud::PAGE_EDIT,
                static fn (BlogPost $post): string => sprintf('Modifier l’article « %s »', $post->getTitle()),
            )
            ->setPageTitle(
                Crud::PAGE_DETAIL,
                static fn (BlogPost $post): string => sprintf('Article « %s »', $post->getTitle()),
            );
    }

    public function configureActions(Actions $actions): Actions
    {
        $previewAction = Action::new('preview', 'Prévisualiser', 'fas fa-arrow-up-right-from-square')
            ->linkToRoute('admin_blog_post_preview', static fn (BlogPost $post): array => ['id' => $post->getId()])
            ->setHtmlAttributes([
                'target' => '_blank',
                'rel' => 'noopener noreferrer',
            ])
            ->displayIf(static fn (BlogPost $post): bool => $post->getId() !== null);

        return $actions
            ->add(Crud::PAGE_INDEX, $previewAction)
            ->add(Crud::PAGE_EDIT, $previewAction)
            ->add(Crud::PAGE_DETAIL, $previewAction)
            ->update(Crud::PAGE_INDEX, Action::NEW, static fn (Action $action): Action => $action->setLabel('Nouvel article'))
            ->update(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN, static fn (Action $action): Action => $action->setLabel('Enregistrer et revenir'))
            ->update(Crud::PAGE_EDIT, Action::SAVE_AND_CONTINUE, static fn (Action $action): Action => $action->setLabel('Enregistrer et continuer'))
            ->update(Crud::PAGE_NEW, Action::SAVE_AND_RETURN, static fn (Action $action): Action => $action->setLabel('Créer l’article'))
            ->update(Crud::PAGE_NEW, Action::SAVE_AND_ADD_ANOTHER, static fn (Action $action): Action => $action->setLabel('Créer et ajouter un autre'));
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(ChoiceFilter::new('status', 'Statut')->setChoices([
                'Brouillon' => BlogPost::STATUS_DRAFT,
                'Publié' => BlogPost::STATUS_PUBLISHED,
            ]))
            ->add(BooleanFilter::new('featured', 'Mis en avant'))
            ->add(BooleanFilter::new('noIndex', 'Noindex'))
            ->add(EntityFilter::new('primaryCategory', 'Catégorie'))
            ->add(EntityFilter::new('tags', 'Tags'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();

        if (Crud::PAGE_INDEX === $pageName) {
            yield TextField::new('title', 'Titre');
            yield ChoiceField::new('status', 'Statut')
                ->setChoices([
                    'Brouillon' => BlogPost::STATUS_DRAFT,
                    'Publié' => BlogPost::STATUS_PUBLISHED,
                ])
                ->renderAsBadges([
                    BlogPost::STATUS_PUBLISHED => 'success',
                    BlogPost::STATUS_DRAFT => 'warning',
                ]);
            yield TextField::new('primaryCategory', 'Catégorie');
            yield IntegerField::new('readingTime', 'Lecture');
            yield BooleanField::new('featured', 'Mis en avant');
            yield BooleanField::new('noIndex', 'Noindex');
            yield DateTimeField::new('publishedAt', 'Publié le');
            yield DateTimeField::new('updatedAt', 'Mis à jour le');

            return;
        }

        yield FormField::addTab('Éditorial')->setIcon('fas fa-pen');
        yield FormField::addFieldset('Base de l’article')
            ->setHelp('Tu peux rédiger librement puis laisser l’admin compléter le SEO et le temps de lecture automatiquement.');
        yield TextField::new('title', 'Titre')
            ->setColumns(8)
            ->setHelp('Titre public de l’article. Garde-le clair et direct.');
        yield SlugField::new('slug', 'Slug')
            ->setTargetFieldName('title')
            ->setColumns(4)
            ->setHelp('URL de l’article. Laisse EasyAdmin le générer si tu veux.');
        yield TextareaField::new('excerpt', 'Extrait')
            ->setNumOfRows(4)
            ->setColumns(12)
            ->setHelp('Résumé affiché dans la liste blog et utilisé comme base SEO si besoin.');
        yield CodeEditorField::new('content', 'Contenu HTML')
            ->setLanguage('xml')
            ->setNumOfRows(28)
            ->hideLineNumbers()
            ->setColumns(12)
            ->setHelp('HTML simple conseillé : titres, paragraphes, listes, liens, citations. Pour un bloc code, utilise par exemple &lt;pre&gt;&lt;code class=&quot;language-php&quot;&gt;...&lt;/code&gt;&lt;/pre&gt;. Le rendu éditeur + bouton copier se fait automatiquement côté front.');
        yield ImageField::new('featuredImagePath', 'Image mise en avant')
            ->setBasePath('/uploads/blog')
            ->setUploadDir('public/uploads/blog')
            ->setUploadedFileNamePattern('blog-[timestamp].[extension]')
            ->setRequired(false)
            ->setColumns(12)
            ->setHelp('Recommandé : 1600x900 px minimum, WebP/JPG, inférieur à 500 Ko.');

        yield FormField::addTab('Publication')->setIcon('fas fa-newspaper');
        yield ChoiceField::new('status', 'Statut')
            ->setChoices([
                'Brouillon' => BlogPost::STATUS_DRAFT,
                'Publié' => BlogPost::STATUS_PUBLISHED,
            ])
            ->renderExpanded()
            ->setColumns(4);
        yield DateTimeField::new('publishedAt', 'Publié le')
            ->setRequired(false)
            ->setColumns(4)
            ->setHelp('Si tu publies sans date, elle sera remplie automatiquement.');
        yield TextField::new('authorName', 'Auteur')
            ->setColumns(4);
        yield AssociationField::new('primaryCategory', 'Catégorie principale')
            ->setCrudController(BlogCategoryCrudController::class)
            ->setRequired(false)
            ->autocomplete()
            ->setColumns(6);
        yield AssociationField::new('tags', 'Tags')
            ->setCrudController(BlogTagCrudController::class)
            ->autocomplete()
            ->setFormTypeOption('by_reference', false)
            ->setColumns(6);
        yield BooleanField::new('featured', 'Mis en avant')
            ->setColumns(3)
            ->setHelp('Affiché dans la sélection éditoriale de la sidebar.');
        yield IntegerField::new('readingTime', 'Temps de lecture (auto)')
            ->hideOnForm()
            ->setHelp('Calculé automatiquement à partir du contenu.');

        yield FormField::addTab('SEO')->setIcon('fas fa-search');
        yield FormField::addFieldset('Balises SEO')
            ->setHelp('Laisse vide si tu veux reprendre automatiquement le titre et l’extrait.');
        yield TextField::new('seoTitle', 'SEO title')
            ->setRequired(false)
            ->setColumns(6)
            ->setHelp('Recommandé : 55 à 65 caractères.');
        yield TextField::new('ogTitle', 'Open Graph title')
            ->setRequired(false)
            ->setColumns(6);
        yield TextareaField::new('metaDescription', 'Meta description')
            ->setRequired(false)
            ->setNumOfRows(4)
            ->setColumns(6)
            ->setHelp('Recommandé : 140 à 160 caractères.');
        yield TextareaField::new('ogDescription', 'Open Graph description')
            ->setRequired(false)
            ->setNumOfRows(4)
            ->setColumns(6);
        yield TextField::new('canonicalUrl', 'Canonical')
            ->setRequired(false)
            ->setColumns(8)
            ->setHelp('Laisse vide dans la plupart des cas.');
        yield BooleanField::new('noIndex', 'Noindex')
            ->setColumns(4)
            ->setHelp('Active-le uniquement pour un article à exclure de Google.');

        yield FormField::addTab('Métadonnées')->setIcon('fas fa-clock');
        yield DateTimeField::new('createdAt', 'Créé le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis à jour le')->hideOnForm();
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof BlogPost) {
            $this->prepareBlogPost($entityInstance);
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof BlogPost) {
            $this->prepareBlogPost($entityInstance);
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function prepareBlogPost(BlogPost $blogPost): void
    {
        if ('' === trim($blogPost->getSlug())) {
            $blogPost->setSlug($this->slugify($blogPost->getTitle()));
        }

        if (BlogPost::STATUS_PUBLISHED === $blogPost->getStatus() && null === $blogPost->getPublishedAt()) {
            $blogPost->setPublishedAt(new \DateTimeImmutable());
        }

        $blogPost->setReadingTime($this->estimateReadingTime($blogPost->getExcerpt(), $blogPost->getContent()));

        if (null === $blogPost->getSeoTitle()) {
            $blogPost->setSeoTitle($blogPost->getTitle());
        }

        if (null === $blogPost->getOgTitle()) {
            $blogPost->setOgTitle($blogPost->getSeoTitle() ?? $blogPost->getTitle());
        }

        if (null === $blogPost->getMetaDescription()) {
            $blogPost->setMetaDescription($this->truncateText($blogPost->getExcerpt(), 160));
        }

        if (null === $blogPost->getOgDescription()) {
            $blogPost->setOgDescription($blogPost->getMetaDescription());
        }

        $blogPost->touch();
    }

    private function slugify(string $value): string
    {
        return mb_strtolower($this->slugger->slug($value)->toString());
    }

    private function estimateReadingTime(string ...$parts): int
    {
        $plainText = trim(strip_tags(implode(' ', $parts)));
        $wordCount = str_word_count($plainText);

        if ($wordCount < 1) {
            return 1;
        }

        return max(1, (int) ceil($wordCount / 220));
    }

    private function truncateText(string $text, int $limit): string
    {
        $text = trim(strip_tags($text));

        if ($text === '' || mb_strlen($text) <= $limit) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $limit - 1)) . '…';
    }
}
