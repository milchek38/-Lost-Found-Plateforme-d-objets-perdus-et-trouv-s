<?php

namespace App\Form;

use App\Entity\User;
use App\Entity\Transaction;
use App\Entity\AnnonceRecherche;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class TransactionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add("statut", ChoiceType::class, [
                'choices' => array(
                 'En attente de paiement' =>  'En attente de paiement', 
                 'En attente de validation' =>  'En attente de validation',
                 'Validé' => 'Validé'
                ),
             
            ])

            ->add('dateDeTransaction', DateTimeType::class,[
                'html5' => true,
                'widget' => 'single_text'
            ])

            ->add('AnnonceRecherche',EntityType::class,[
                'class' => AnnonceRecherche::class,
                'choice_label' => 'titre',
                 'multiple' => false,
                 'expanded' => false 
            ])
            // ->add('AnnonceTrouve',EntityType::class,[
            //     'class' => AnnonceTrouve::class,
            //     'choice_label' => 'titre',
                // 'multiple' => true,
                // 'expanded' => true 
            // ])
            ->add('idUser',EntityType::class,[
                'class' => User::class,
                'choice_label' => 'email',
                // 'multiple' => true,
                // 'expanded' => true 
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Transaction::class,
        ]);
    }
}
