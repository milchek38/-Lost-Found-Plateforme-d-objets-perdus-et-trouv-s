<?php

namespace App\Form;

use App\Entity\TrouveurObjet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

class TrouveurEditRibType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('rib', null, [
            'constraints' => [
                new Assert\Iban([
                    'message' => 'Ceci n\'est pas un numéro de compte bancaire international (IBAN) valide.'
                ])
            ]
        ])

        ->add('_token', HiddenType::class, [
            'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
           ])
            // ->add('pays')
            // ->add('rue')
            // ->add('ville')
            // ->add('codePostal')
            // ->add('idUser')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TrouveurObjet::class,
        ]);
    }
}
