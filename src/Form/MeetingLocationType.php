<?php

namespace App\Form;

use App\Entity\MeetingLocation;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Code4Recovery\Spec;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class MeetingLocationType extends AbstractType
{
    protected $types = ["X", "XB"];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $spec = new Spec();
        $specs = array_flip($spec->getTypesByLanguage('en'));
        $types = $this->types;
        $builder
            ->add('name')
            ->add('notes')
            ->add('locality')
           ->add('types', ChoiceType::class, [
               "choices"=>$specs,
               "expanded" => true,
               "multiple" => true,
               "label" => "Is Accessible",
               "choice_filter" => function($val) use ($types):bool{
                   return in_array($val, $types);
            }]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MeetingLocation::class,
        ]);
    }
}
