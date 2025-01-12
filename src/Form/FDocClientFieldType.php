<?php

namespace App\Form;

use App\Helper\Lang;
use App\Entity\FDocClientField;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class FDocClientFieldType extends AbstractType
{
    public function __construct(private RouterInterface $router)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('propertyType', ChoiceType::class, [
                'label' => Lang::trans('fdoc_client_field_propertyType'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
                'choices' => [
                    'Дом' => 'Дом',
                    'Квартира' => 'Квартира',
                    'Земельный участок' => 'Земельный участок',
                ]
            ])
            ->add('firstName', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_firstName'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('lastName', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_lastName'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('middleName', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_middleName'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('birthDate', DateType::class, [
                'label' => Lang::trans('fdoc_client_field_birthDate'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
                'widget' => 'single_text',
                'html5' => true,
                'format' => 'yyyy-MM-dd',
            ])
            ->add('passportSeriesNumber', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_passportSeriesNumber'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('passportIssuedDate', DateType::class, [
                'label' => Lang::trans('fdoc_client_field_passportIssuedDate'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
                'widget' => 'single_text',
                'html5' => true,
                'format' => 'yyyy-MM-dd',
            ])
            ->add('passportDepartmentCode', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_passportDepartmentCode'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('passportIssuedBy', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_passportIssuedBy'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('registrationAddress', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_registrationAddress'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('phoneNumber', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_phoneNumber'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('email', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_email'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('cadastralNumber', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_cadastralNumber'),
                'required' => true,
                'attr' => [
                    'placeholder' => '23:43:0205055:123',
                    'min-length' => 15,
                    'max-length' => 20,
                    'data-address' => "f_doc_contract_client_objectAddress",
                    'data-url' => $this->router->generate('api_fdoc_contract_get_address_cadastr'),
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ]),
                    new Length([
                        'max' => 20,
                        'maxMessage' => Lang::trans('The cadastral number should be no longer than 20 characters'),
                    ])
                ],
            ])
            ->add('objectAddress', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_objectAddress'),
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('landCadastralNumber', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_landCadastralNumber'),
                'required' => false,
                'attr' => [
                    'placeholder' => '23:43:0205055:123',
                    'minlength' => 15,
                    'maxlength' => 20
                ],
                'constraints' => [
                    new Length([
                        'max' => 20,
                        'maxMessage' => Lang::trans('The cadastral number should be no longer than 20 characters'),
                    ])
                ],
            ])
            ->add('propertyCost', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_propertyCost'),
                'required' => true,
                'attr' => [
                    'class' => 'js-format-thousands'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ])
            ->add('commissionCost', TextType::class, [
                'label' => Lang::trans('fdoc_client_field_commissionCost'),
                'required' => true,

                'attr' => [
                    'class' => 'js-format-thousands'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => Lang::trans('This field cannot be empty')
                    ])
                ],
            ]);

        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event) {
            $data = $event->getData();

            if (isset($data['commissionCost'])) {
                $data['commissionCost'] = str_replace(' ', '', $data['commissionCost']);
                $event->setData($data);
            }

            if (isset($data['propertyCost'])) {
                $data['propertyCost'] = str_replace(' ', '', $data['propertyCost']);
                $event->setData($data);
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => FDocClientField::class,
        ]);
    }
}
