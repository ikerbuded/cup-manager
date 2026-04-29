<?php

namespace App\Form;

use App\Entity\Equip;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class EquipType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de l\'Equip'
            ])
            ->add('grup', ChoiceType::class, [
                'label' => 'Fase / Grup',
                'choices'  => [
                    'Grup A' => 'A',
                    'Grup B' => 'B',
                ],
            ])
            ->add('color', ColorType::class, [
                'label' => 'Color de l\'Equip',
                'attr' => ['class' => 'h-12 w-full cursor-pointer rounded-xl border-none p-1']
            ])
            ->add('escut', FileType::class, [
                'label' => 'Escut (Imatge)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/svg+xml',
                        ],
                        'mimeTypesMessage' => 'Si us plau, puja una imatge vàlida (JPG, PNG, SVG)',
                    ])
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Equip::class,
        ]);
    }
}
