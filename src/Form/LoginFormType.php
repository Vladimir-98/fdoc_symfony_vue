<?php

namespace App\Form;

use App\Helper\Lang;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class LoginFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => Lang::trans('Email'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('Please enter your email address'),
                    ]),
                ],
            ])
            ->add('password', PasswordType::class, [
                'label' => Lang::trans('Password'),
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('Please enter your password'),
                    ]),
                ],
            ])
//            ->add('remember_me', CheckboxType::class, [
//                'label' => Lang::trans('Remember me'),
//                'required' => false,
//                'mapped' => false,
//            ])
            ->add('submit', SubmitType::class, [
                'label' => Lang::trans('Sign In'),
                'attr' => ['class' => 'btn btn-primary']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
            'csrf_field_name' => '_csrf_token',
            'csrf_token_id'   => 'authenticate',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'login';
    }
}
