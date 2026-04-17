<?php

namespace App\Form;

use App\Entity\User;
use App\Entity\Notification;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;

class NotificationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('DateDenvoi', DateTimeType::class,[
            //     'html5' => true,
            //     'widget' => 'single_text'
            // ])
            ->add('contenu')
            
            ->add("typeNotif", ChoiceType::class, [
                'choices' => [
                    'demande de paiement' => "demande de paiement",
                    'information de paiement effectué' => "information de paiement effectué",
                    'information de paiement vers le trouveur' => "information de paiement vers le trouveur",
                    'information Administrateur' => "information Administrateur",
                    'information de  Validation' => "information de Validation",
                ]
            ])
            ->add('numeroAnnonceRecherche')
            // ->add("statut", ChoiceType::class, [
            //     'choices' => array(
            //         'Non lu' =>  0, 
            //         'Lu' =>  1,
            //     ),
             
            // ])
            // ->add('idExpediteur',IntegerType::class,[
            //     'required' => false
            // ])

            ->add('_token', HiddenType::class, [
                'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
               ])
               
            ->add('numeroAnnonceTrouve',IntegerType::class,[
                'required' => false
            ])
            ->add('idTransaction',IntegerType::class,[
                'required' => false
            ])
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
            'data_class' => Notification::class,
        ]);
    }
}
