<?php

declare(strict_types=1);

namespace App\Form\Admin;

use App\Entity\ProjectCard;
use EasyCorp\Bundle\EasyAdminBundle\Form\Type\FileUploadType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ProjectCardType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre',
            ])
            ->add('categoryLabel', TextType::class, [
                'label' => 'Catégorie',
            ])
            ->add('summary', TextareaType::class, [
                'label' => 'Résumé',
            ])
            ->add('imagePath', FileUploadType::class, [
                'label' => 'Image du projet',
                'required' => false,
                'upload_dir' => 'public/uploads/projects',
                'upload_filename' => 'project-[timestamp]-[slug].[extension]',
                'download_path' => '/uploads/projects',
                'help' => 'Recommandé : capture ou mockup 1200x900 px, WebP ou JPG, inférieur à 500 Ko.',
            ])
            ->add('detailTitle', TextType::class, [
                'label' => 'Titre de la modale',
            ])
            ->add('detailContext', TextareaType::class, [
                'label' => 'Contexte',
                'help' => 'Explique le besoin métier ou la situation de départ.',
            ])
            ->add('detailIntervention', TextareaType::class, [
                'label' => 'Intervention',
                'help' => 'Décris concrètement ton rôle et ce que tu as mis en place.',
            ])
            ->add('detailStack', TextType::class, [
                'label' => 'Stack détaillée',
                'help' => 'Exemple : Symfony, API Platform, PostgreSQL, EasyAdmin.',
            ])
            ->add('detailOutcome', TextareaType::class, [
                'label' => 'Résultat',
                'help' => 'Ce que le projet a amélioré ou débloqué.',
            ])
            ->add('detailFacts', TextareaType::class, [
                'label' => 'Faits clés',
                'help' => 'Une ligne par fait : workflow, export, auth, filtres, refacto, etc.',
            ])
            ->add('linkLabel', TextType::class, [
                'label' => 'Libellé du lien',
            ])
            ->add('projectUrl', TextType::class, [
                'label' => 'URL du projet',
            ])
            ->add('sortOrder', IntegerType::class, [
                'label' => 'Ordre',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProjectCard::class,
        ]);
    }
}
