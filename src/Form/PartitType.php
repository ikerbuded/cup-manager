<?php

namespace App\Form;

use App\Entity\Equip;
use App\Entity\Partit;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PartitType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('local', EntityType::class, [
                'class' => Equip::class,
                'choice_label' => 'nom',
                'label' => 'Equip Local',
                'placeholder' => 'Selecciona un equip',
                'required' => false,
            ])
            ->add('visitant', EntityType::class, [
                'class' => Equip::class,
                'choice_label' => 'nom',
                'label' => 'Equip Visitant',
                'placeholder' => 'Selecciona un equip',
                'required' => false,
            ])
            ->add('grup', ChoiceType::class, [
                'choices'  => [
                    'Fase de Grups (Cap)' => null,
                    'Grup A' => 'A',
                    'Grup B' => 'B',
                    'Semifinals' => 'SF',
                    'Final' => 'F',
                ],
                'required' => false,
                'label' => 'Fase del Torneig',
                'attr' => ['class' => 'w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl']
            ])
            ->add('golsLocal', IntegerType::class, [
                'label' => 'Gols Local',
                'required' => false,
                'attr' => ['min' => 0]
            ])
            ->add('golsVisitant', IntegerType::class, [
                'label' => 'Gols Visitant',
                'required' => false,
                'attr' => ['min' => 0]
            ])
            ->add('estat', ChoiceType::class, [
                'choices'  => [
                    'Pendent' => 'Pendent',
                    'Finalitzat' => 'Finalitzat',
                ],
                'label' => 'Estat del Partit'
            ])
            ->add('dataPartit', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Data i Hora del partit',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Partit::class,
        ]);
    }
}
