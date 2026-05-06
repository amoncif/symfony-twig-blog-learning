<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\ContactRequestData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ContactRequestType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Nom',
                'attr' => [
                    'placeholder' => 'Votre nom',
                    'autocomplete' => 'name',
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mail',
                'attr' => [
                    'placeholder' => 'vous@entreprise.fr',
                    'autocomplete' => 'email',
                ],
            ])
            ->add('company', TextType::class, [
                'label' => 'Société',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Entreprise ou activité',
                    'autocomplete' => 'organization',
                ],
            ])
            ->add('phone', TextType::class, [
                'label' => 'Téléphone (optionnel)',
                'required' => false,
                'attr' => [
                    'placeholder' => '06 00 00 00 00',
                    'autocomplete' => 'tel',
                ],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Votre besoin',
                'attr' => [
                    'placeholder' => 'Décrivez le projet, le contexte ou le blocage actuel.',
                    'rows' => 6,
                ],
            ])
            ->add('startedAt', HiddenType::class)
            ->add('website', TextType::class, [
                'label' => false,
                'required' => false,
                'mapped' => true,
                'attr' => [
                    'tabindex' => '-1',
                    'autocomplete' => 'off',
                ],
                'row_attr' => [
                    'class' => 'contact-form__trap',
                    'aria-hidden' => 'true',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContactRequestData::class,
        ]);
    }
}
