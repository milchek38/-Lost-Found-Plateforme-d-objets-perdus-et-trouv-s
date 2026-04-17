<?php

namespace App\Form;

use App\Entity\Litige;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class LitigeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('objet',TextType::class,[
                'label' => 'motif de votre litige',
                 'attr' => ['placeholder' =>'exemple: l\'objet n\'est pas le bon  ou la personne ne répond pas'],
                 'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                     ]),
                    ]
            ])

            ->add('_token', HiddenType::class, [
                'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
               ])

            ->add('message', TextareaType::class, [
                    'attr' =>['rows' =>'8','placeholder' => 'Contenu de votre message'],
                    'constraints' => [
                        new Length([
                            'max' => 2000,
                            'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                         ]),
                        ] 
            ])
            // ->add('dateLitige')
            // ->add('idTransaction',IntegerType::class,)
            ->add('idTransaction', HiddenType::class, [
                'mapped' => false,
            ])

           
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Litige::class,
        ]);
    }
}
