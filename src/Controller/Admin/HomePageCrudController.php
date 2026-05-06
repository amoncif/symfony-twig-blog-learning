<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\HomePage;
use App\Form\Admin\InterestItemType;
use App\Form\Admin\ProjectCardType;
use App\Form\Admin\SkillItemType;
use App\Form\Admin\SocialLinkType;
use App\Form\Admin\StatisticItemType;
use App\Form\Admin\TestimonialType;
use App\Form\Admin\TimelineEntryType;
use App\Form\Admin\WorkPhaseItemType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class HomePageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return HomePage::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Page d’accueil')
            ->setEntityLabelInPlural('Page d’accueil')
            ->setDefaultSort(['id' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();

        yield FormField::addTab('Branding')->setIcon('fas fa-id-badge');
        yield FormField::addFieldset('Identité visuelle');
        yield TextField::new('brandName', 'Prénom / marque');
        yield TextField::new('brandLine', 'Nom / ligne');
        yield ImageField::new('brandLogoPath', 'Logo / avatar navigation')
            ->setBasePath('/uploads/branding')
            ->setUploadDir('public/uploads/branding')
            ->setUploadedFileNamePattern('brand-logo-[timestamp].[extension]')
            ->setRequired(false)
            ->setHelp('Recommandé : image carrée 240x240 px minimum, fond propre ou transparent, WebP ou PNG, inférieur à 200 Ko. Cette image sert aussi de favicon si aucun favicon dédié n’est défini.');

        yield FormField::addTab('Hero')->setIcon('fas fa-star');
        yield FormField::addFieldset('Texte principal');
        yield TextField::new('heroGreeting', 'Accroche courte');
        yield TextField::new('heroTitle', 'Titre hero');
        yield TextField::new('heroRole', 'Rôle principal');
        yield TextField::new('heroLocation', 'Sous-ligne / localisation');
        yield TextareaField::new('heroDescription', 'Description hero');
        yield FormField::addFieldset('CTA hero');
        yield TextField::new('heroPrimaryCtaLabel', 'Libellé CTA principal');
        yield TextField::new('heroPrimaryCtaUrl', 'Lien CTA principal');
        yield TextField::new('heroSecondaryCtaLabel', 'Libellé CTA secondaire');
        yield TextField::new('heroSecondaryCtaUrl', 'Lien CTA secondaire');
        yield FormField::addFieldset('Images hero');
        yield ImageField::new('heroImageLightPath', 'Photo hero')
            ->setBasePath('/uploads/homepage')
            ->setUploadDir('public/uploads/homepage')
            ->setUploadedFileNamePattern('hero-[timestamp].[extension]')
            ->setRequired(false)
            ->setHelp('Recommandé : portrait vertical 900x1100 px, WebP ou PNG, inférieur à 600 Ko.');
        yield ImageField::new('heroImageDarkPath', 'Photo hero dark mode')
            ->setBasePath('/uploads/homepage')
            ->setUploadDir('public/uploads/homepage')
            ->setUploadedFileNamePattern('hero-dark-[timestamp].[extension]')
            ->setRequired(false)
            ->setHelp('Recommandé : même cadrage que la photo hero, 900x1100 px, pour garder un rendu cohérent en mode sombre.');

        yield FormField::addTab('À propos')->setIcon('fas fa-user');
        yield FormField::addFieldset('Bloc à propos');
        yield ImageField::new('aboutImagePath', 'Photo section À propos')
            ->setBasePath('/uploads/homepage')
            ->setUploadDir('public/uploads/homepage')
            ->setUploadedFileNamePattern('about-[timestamp].[extension]')
            ->setRequired(false)
            ->setHelp('Recommandé : portrait ou demi-buste 900x1100 px, fond propre, inférieur à 600 Ko.');
        yield TextField::new('aboutTitle', 'Titre À propos');
        yield TextareaField::new('aboutContent', 'Texte À propos');
        yield FormField::addFieldset('CV');
        yield TextField::new('resumeDownloadLabel', 'Libellé bouton CV');
        yield TextField::new('resumeDownloadPath', 'Lien CV');

        yield FormField::addTab('Réseaux & avis')->setIcon('fas fa-comments');
        yield FormField::addFieldset('Réseaux sociaux');
        yield TextField::new('socialHeading', 'Titre réseaux');
        yield CollectionField::new('socialLinks')->setEntryType(SocialLinkType::class)->allowAdd()->allowDelete()->renderExpanded();
        yield FormField::addFieldset('Avis');
        yield TextField::new('testimonialTitle', 'Titre avis');
        yield TextareaField::new('testimonialIntro', 'Introduction avis');
        yield CollectionField::new('testimonials')->setEntryType(TestimonialType::class)->allowAdd()->allowDelete()->renderExpanded();

        yield FormField::addTab('Parcours')->setIcon('fas fa-briefcase');
        yield FormField::addFieldset('Chronologie');
        yield TextField::new('educationTitle', 'Titre formation');
        yield TextField::new('experienceTitle', 'Titre expérience');
        yield CollectionField::new('timelineEntries')->setEntryType(TimelineEntryType::class)->allowAdd()->allowDelete()->renderExpanded();

        yield FormField::addTab('Compétences')->setIcon('fas fa-layer-group');
        yield FormField::addFieldset('Compétences');
        yield TextField::new('skillsTitle', 'Titre compétences');
        yield CollectionField::new('skills')->setEntryType(SkillItemType::class)->allowAdd()->allowDelete()->renderExpanded();
        yield FormField::addFieldset('Centres d’intérêt');
        yield TextField::new('interestsTitle', 'Titre centres d’intérêt');
        yield CollectionField::new('interests')->setEntryType(InterestItemType::class)->allowAdd()->allowDelete()->renderExpanded();
        yield FormField::addFieldset('Repères');
        yield TextField::new('statisticsTitle', 'Titre statistiques');
        yield CollectionField::new('statistics')->setEntryType(StatisticItemType::class)->allowAdd()->allowDelete()->renderExpanded();

        yield FormField::addTab('Méthode & projets')->setIcon('fas fa-diagram-project');
        yield FormField::addFieldset('Méthode de travail');
        yield TextField::new('workPhasesTitle', 'Titre méthode');
        yield CollectionField::new('workPhases')->setEntryType(WorkPhaseItemType::class)->allowAdd()->allowDelete()->renderExpanded();
        yield FormField::addFieldset('Sélection de projets');
        yield TextField::new('projectsTitle', 'Titre projets');
        yield TextareaField::new('projectsIntro', 'Introduction projets');
        yield CollectionField::new('projects')->setEntryType(ProjectCardType::class)->allowAdd()->allowDelete()->renderExpanded();

        yield FormField::addTab('CTA & footer')->setIcon('fas fa-paper-plane');
        yield FormField::addFieldset('Bloc de contact');
        yield TextField::new('ctaTitle', 'Titre CTA final');
        yield TextareaField::new('ctaDescription', 'Texte CTA final');
        yield TextField::new('ctaButtonLabel', 'Bouton CTA final');
        yield TextField::new('ctaButtonUrl', 'Lien CTA final');
        yield FormField::addFieldset('Footer');
        yield TextField::new('footerCopyright', 'Copyright footer');
    }
}
