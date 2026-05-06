<?php

declare(strict_types=1);

namespace App\Form\Admin;

use App\Entity\Testimonial;
use EasyCorp\Bundle\EasyAdminBundle\Form\Type\FileUploadType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TestimonialType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('authorName', TextType::class, [
                'label' => 'Nom',
            ])
            ->add('avatarPath', FileUploadType::class, [
                'label' => 'Photo / avatar',
                'required' => false,
                'upload_dir' => 'public/uploads/testimonials',
                'upload_filename' => 'testimonial-[timestamp]-[slug].[extension]',
                'download_path' => '/uploads/testimonials',
                'help' => 'Recommandé : portrait carré 480x480 px, WebP ou PNG, inférieur à 250 Ko.',
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Contenu',
            ])
            ->add('sortOrder', IntegerType::class, [
                'label' => 'Ordre',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Testimonial::class,
        ]);
    }
}
