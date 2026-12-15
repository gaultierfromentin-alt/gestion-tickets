<?php

namespace App\Form;

use App\Entity\Etat;
use App\Entity\Responsable;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotNull;

final class AdminTicketType extends AbstractType
{
    public function getParent(): string
    {
        return TicketType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('etat', EntityType::class, [
                'class' => Etat::class,
                'choice_label' => 'nom',
                'label' => 'État',
                'placeholder' => 'Choisir un état',
                'constraints' => [
                    new NotNull(message: 'Choisissez un état.'),
                ],
            ])
            ->add('responsable', EntityType::class, [
                'class' => Responsable::class,
                'choice_label' => 'nom',
                'label' => 'Responsable',
                'placeholder' => 'Non attribué',
                'required' => false,
            ]);
    }
}