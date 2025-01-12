<?php

namespace App\Form;

use App\Helper\Lang;
use App\Entity\FDocTemplate;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class FDocTemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $data = $builder->getData();

        $builder
            ->add('name', TextType::class, [
                'label' => Lang::trans('Name'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('parent', EntityType::class, [
                'label' => Lang::trans('Main template'),
                'help' => Lang::trans('Attach to main document'),
                'choice_label' => 'name',
                'required' => false,
                'class' => FDocTemplate::class,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('f')
                        ->where('f.parent IS NULL');
                }
            ])
            ->add('template', TextareaType::class, [
                'label' => Lang::trans('Template'),
                'required' => false,
                'attr' => [
                    'data-froala' => '',
                    'data-constants' => json_encode($options['constants']),
                    'data-value' => json_encode($data->getTemplate()),
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('isRemoved', ChoiceType::class, [
                'label' => Lang::trans('IsRemoved'),
                'choices' => [
                    Lang::trans('Yes') => 1,
                    Lang::trans('No') => 0,
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => Lang::trans('Save'),
                'attr' => ['class' => 'btn btn-primary']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => FDocTemplate::class,
            'constants' => [],
        ]);
    }
}
