<?php

declare(strict_types=1);

namespace App\Form\Admin;

use App\Entity\TimelineEntry;
use App\Enum\TimelineGroup;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TimelineEntryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('groupName', EnumType::class, [
                'class' => TimelineGroup::class,
                'choice_label' => static fn (TimelineGroup $group): string => $group->label(),
            ])
            ->add('title', TextType::class)
            ->add('subtitle', TextType::class)
            ->add('periodLabel', TextType::class)
            ->add('description', TextareaType::class)
            ->add('sortOrder', IntegerType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TimelineEntry::class,
        ]);
    }
}
