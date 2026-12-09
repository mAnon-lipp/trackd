<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

/**
 * @extends AbstractType<Review>
 */
class DiaryEntryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (!$options['is_edit']) {
            $builder
                ->add('artist', TextType::class, [
                    'mapped' => false,
                    'constraints' => [
                        new NotBlank(message: 'Saisissez un artiste.'),
                    ],
                ])
                ->add('album', TextType::class, [
                    'mapped' => false,
                    'constraints' => [
                        new NotBlank(message: 'Saisissez un album.'),
                    ],
                ])
                ->add('listenedAt', DateType::class, [
                    'widget' => 'single_text',
                    'input' => 'datetime_immutable',
                    'attr' => [
                        'max' => (new \DateTimeImmutable())->format('Y-m-d'),
                    ],
                    'constraints' => [
                        new NotBlank(message: 'Choisissez une date d’écoute valide.'),
                        new LessThanOrEqual(
                            value: 'today',
                            message: 'La date d’écoute ne peut pas être dans le futur.',
                        ),
                    ],
                ]);
        }

        $builder
            ->add('rating', ChoiceType::class, [
                'choices' => [
                    '1 étoile' => 1,
                    '2 étoiles' => 2,
                    '3 étoiles' => 3,
                    '4 étoiles' => 4,
                    '5 étoiles' => 5,
                ],
                'expanded' => true,
                'constraints' => [
                    new NotBlank(message: 'Choisissez une note de 1 à 5 étoiles.'),
                    new Range(
                        min: 1,
                        max: 5,
                        notInRangeMessage: 'Choisissez une note de 1 à 5 étoiles.',
                    ),
                ],
            ])
            ->add('comment', TextareaType::class, [
                'required' => false,
            ])
            ->add('isFavorite', CheckboxType::class, [
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
            'is_edit' => false,
        ]);
        $resolver->setAllowedTypes('is_edit', 'bool');
    }
}
