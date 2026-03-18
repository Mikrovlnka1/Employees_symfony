<?php

namespace App\Form;

use App\Entity\Employee;
use App\Entity\Role;
use App\Repository\RoleRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class EmployeeType extends AbstractType
{
    private RoleRepository $roleRepository;

    public function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $roles = array_flip($this->roleRepository->findAllRoles());
        $builder
            ->add('firstName', TextType::class, [
                'required' => true,
                'label' => 'Jméno'
            ])
            ->add('lastName', TextType::class, [
                'required' => true,
                'label' => 'Příjmení'
            ])
            ->add('email', EmailType::class, [
                'required' => true,
                'label' => 'Email'

            ])
            ->add('phone', TextType::class, [
                'required' => false,
                'label' => 'Telefon',
                'attr' => [
                    'placeholder' => '+420123456789',
                ],
            ])
            ->add('birthDate', DateType::class, [
                    'widget' => 'single_text',
                    'input' => 'datetime_immutable',
                    'required' => true,
                    'label' => 'Datum narození',
                    'attr' => [
                        'max' => (new \DateTime())->format('Y-m-d'),
                    ],
                ]
            )
            ->add('website', TextType::class, [
                'required' => false,
                'label' => 'Webová stránka',
                'attr' => [
                    'placeholder' => 'www.stranka.cz',
                ],
            ])
            ->add('image', TextType::class, [
                'required' => false,
                'label' => 'Obrázek (URL)',
            ])
            ->add('bio', TextareaType::class, [
                'required' => true,
                'label' => 'Bio',
            ])
            ->add('positions', EntityType::class, [
                'class' => Role::class,
                'label' => 'Pozice',
                'choice_label' => 'name',
                'multiple' => true,
                'by_reference' => false,
                'expanded' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employee::class,
        ]);
    }
}
