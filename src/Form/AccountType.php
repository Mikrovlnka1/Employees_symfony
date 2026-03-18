<?php

namespace App\Form;

use App\Entity\Account;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use function PHPUnit\Framework\logicalAnd;

class AccountType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Název účtu',
                'required' => true,
            ])
            ->add('type', TextType::class, [
                'label' => 'Typ',
                'required' => true,
            ])
            ->add('expiryDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'label' => 'Datum expirace',
                'required' => false,
                'attr' => [
                    'min' => (new \DateTime())->format('Y-m-d'),
                ],
            ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Account::class,
        ]);
    }
}
