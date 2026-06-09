<?php

namespace App\Form;

use App\Entity\District;
use App\Entity\Group;
use App\Entity\Intergroup;
use App\Entity\Meeting;
use App\Entity\MeetingLocation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Code4Recovery\Spec;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class MeetingType extends AbstractType
{
    protected $type_order;
    protected $ignore_types;

    public function __construct(
        #[Autowire(param: 'type_order')] array $type_order,
        #[Autowire(param: 'ignore_types')] array $ignore_types,
    ){
        $this->type_order = $type_order;
        $this->ignore_types = $ignore_types;
    }
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $spec = new Spec();
        $specs = array_flip($spec->getTypesByLanguage('en'));
        $type_order = $this->type_order;
        $ignore_types = $this->ignore_types;
        $builder
            ->add('name')
            ->add('description')
            ->add('day', ChoiceType::class, [
                "choices"=>[
                    "Sunday"=>0,
                    "Monday"=>1,
                    "Tuesday"=>2,
                    "Wednesday"=>3,
                    "Thursday"=>4,
                    "Friday"=>5,
                    "Saturday"=>6,
        ],
        "expanded" => true,
        "multiple" => true,
        "label" => "Days",
        ])
   ->add('start')
            //->add('stop')
   ->add('types', ChoiceType::class, [
       "choices"=>$specs,
       "expanded" => true,
       "multiple" => true,
       "label" => "Meeting Type(s)",
       "preferred_choices" => $type_order,
       "choice_filter" => function($val) use ($ignore_types):bool{
           return !in_array($val, $ignore_types);
    }
        ])
   ->add('districts', EntityType::class, [
       "class"=>District::class,
       "choice_label"=>'district_number',
       "expanded" => true,
       "multiple" => true,
       "label" => "Districts"
        ])
   ->add('virtual_only')
   ->add('conference_url')
   ->add('conference_url_notes')
   ->add('conference_phone')
   ->add('conference_phone_notes')
   ->add('group_number')
   ->add('disbanded')
/**            ->add('districts', EntityType::class, [
                'class' => District::class,
'choice_label' => 'id',
'multiple' => true,
            ])
            ->add('intergroups', EntityType::class, [
                'class' => Intergroup::class,
'choice_label' => 'id',
'multiple' => true,
            ])             ->add('organizing_group', EntityType::class, [
                'class' => Group::class,
'choice_label' => 'id',
])*/

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Meeting::class,
        ]);
    }
    }
