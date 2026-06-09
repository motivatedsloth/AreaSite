<?php

namespace App\Form;

use App\Entity\Intergroup;
use App\Entity\Meeting;
use App\Entity\MeetingLocation;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IntergroupType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('notes')
            ->add('url')
            ->add('location', EntityType::class, [
                'class' => MeetingLocation::class,
'choice_label' => 'id',
            ])
            ->add('contact', EntityType::class, [
                'class' => User::class,
'choice_label' => 'id',
            ])
            ->add('meetings', EntityType::class, [
                'class' => Meeting::class,
'choice_label' => 'id',
'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Intergroup::class,
        ]);
    }
}
