<?php

namespace App\Form;

use App\Entity\User;
use App\Helper\Lang;
use App\Validator\Constraints\UniqueField;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => Lang::trans('Email'),
                'constraints' => [
                    new Email([
                        'message' => Lang::trans('This value is not a valid email address')
                    ]),
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ]),
                ],
            ])
            ->add('password', PasswordType::class, [
                'label' => Lang::trans('Password'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => Lang::trans('Register'),
                'attr' => ['class' => 'btn btn-primary mt-3']
            ]);

    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
