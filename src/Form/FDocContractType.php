<?php

namespace App\Form;

use App\Helper\Lang;
use App\Entity\User;
use App\Entity\FDocTemplate;
use App\Entity\FDocContract;
use App\Entity\FDocContractStatus;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class FDocContractType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
//            ->add('contractNumber', TextType::class, [
//                'label' => Lang::trans('Contract number'),
//                'disabled' => true,
//                'constraints' => [
//                    new NotBlank([
//                        'message' => Lang::trans('This field cannot be empty')
//                    ])
//                ],
//            ])

//            ->add('status', EntityType::class, [
//                'label' => Lang::trans('Status'),
//                'class' => FDocContractStatus::class,
//                'disabled' => true,
//                'choice_label' => 'name',
//                'constraints' => [
//                    new NotBlank([
//                        'message' => Lang::trans('This field cannot be empty')
//                    ])
//                ],
//            ])

//            ->add('responsibleEmployee', EntityType::class, [
//                'label' => Lang::trans('Responsible employee'),
//                'class' => User::class,
//                'choice_label' => 'email',
//                'disabled' => true,
//                'constraints' => [
//                    new NotBlank([
//                        'message' => Lang::trans('This field cannot be empty')
//                    ])
//                ],
//            ])

            ->add('template', EntityType::class, [
                'label' => Lang::trans('Contract template'),
                'class' => FDocTemplate::class,
                'choice_label' => 'name',
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('f')
                        ->where('f.parent IS NULL');
                },
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])

            ->add('client', FDocClientFieldType::class, [
                'attr' => ['class' => 'nested-form'],
            ])

            ->add('save', SubmitType::class, [
                'label' => Lang::trans('Save'),
                'attr' => ['class' => 'btn btn-primary']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => FDocContract::class,
            'csrf_protection' => false,
        ]);
    }
}
