<?php

namespace App\Form;

use App\Entity\User;
use App\Helper\Lang;
use App\Repository\FDocRepository;
use Symfony\Component\Form\AbstractType;
use App\Validator\Constraints\UniqueField;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class FDocType extends AbstractType
{
    private FDocRepository $repository;

    public function __construct(FDocRepository $repository)
    {
        $this->repository = $repository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {

        $builder
            ->add('user', EntityType::class, [
                'label' => Lang::trans('User'),
                'class' => User::class,
                'choice_label' => 'email',
                'constraints' => [
                    new UniqueField(
                        ['message' => Lang::trans('This user is already assigned')]
                    )
                ],
            ])
            ->add('login', TextType::class, [
                'label' => Lang::trans('Login'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('password', TextType::class, [
                'label' => Lang::trans('Password'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('corpId', TextType::class, [
                'label' => Lang::trans('CorpId'),
                'required' => false,
                'disabled' => true,
            ])
//            ->add('parent', EntityType::class, [
//                'label' => Lang::trans('Parent'),
//                'class' => FDoc::class,
//                'choice_label' => 'login',
//                'required' => false,
//                'placeholder' => '',
//                'help' => Lang::trans('If this is the primary user, leave blank')
//            ])
            ->add('apiKey', TextType::class, [
                'label' => Lang::trans('ApiKey'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('app', TextType::class, [
                'label' => Lang::trans('App name'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('bankBic', TextType::class, [
                'label' => Lang::trans('fdoc_bankBic'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('bankCorrespondentAccount', TextType::class, [
                'label' => Lang::trans('fdoc_bankCorrespondentAccount'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('bankSettlementAccount', TextType::class, [
                'label' => Lang::trans('fdoc_bankSettlementAccount'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('address', TextType::class, [
                'label' => Lang::trans('fdoc_address'),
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
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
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
            // Configure your form options here
        ]);
    }

}
