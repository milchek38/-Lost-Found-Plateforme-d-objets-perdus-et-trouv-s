<?php

namespace App\Form;

use App\Entity\User;
use App\Entity\Message;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class Message1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('messageDate')
            ->add('messageTitre', TextType::class,[
                'label' => 'Titre de votre message',
                "attr" => [
                    "class" => "form-control",
                    'constraints' => [
                        new Length([
                            'max' => 100,
                            'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                         ]),
                        ],
                ]
            ])
            ->add('messageContenu', TextareaType::class, [
                "attr" => [
                    "class" => "form-control",
                ],
                    'label' => 'Contenu de votre message',
                    'attr' =>['rows' =>'8'],
                    'constraints' => [
                        new Length([
                            'max' => 2000,
                            'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                         ]),
                        ]
                
            ])
            ->add('idDestinataire', EntityType::class, [
                     "class" => User::class,
                     'label' => 'email',
                     "choice_label" => "email",
                     "attr" => [
                         "class" => "form-control"
                         ]
                        ]) 


                  
            // ->add('idExpediteur', EntityType::class, [
            //         "class" => User::class,
            //         "choice_label" => "email",
            //         "attr" => [
            //                      "class" => "form-control"
            //                  ]
            //             ]) 
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Message::class,
        ]);
    }
}
