<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Symfony\Component\Form\FormBuilderInterface;
use Vich\UploaderBundle\Form\Type\VichImageType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;

class UserTypeAdminEdit extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'required' => false,
            ])
            // ->add("roles", ChoiceType::class, [
            //     'choices' => [
            //         'Utilisateur' => "ROLE_USER",
            //         'Administrateur' => "ROLE_ADMIN"
            //     ],
            //     'multiple' => true,
            //     'expanded' => true
            // ])
               
            // ->add('password', RepeatedType::class, [
            //     'type' => PasswordType::class,
            //     'required' => false,
            //     'first_options' => [
            //         'label' => 'Mot de Passe'
            //     ],
            //     'second_options' => [
            //         'label' => 'Confirmez votre Mot de Passe'
            //     ],
            //     'invalid_message' => 'Le mot de passe et la confirmation doivent être identique'
            // ])
            
            // ->add('cgv',CheckboxType::class,[
            //     'required' => true,
            //     'label' => ' en cochant la case j\'accepte les conditions générales de vente du site et la charte ',
            // ])

            ->add('nom',TextType::class, [
               'required' => false,
            ])
            ->add('prenom',TextType::class, [
                'required' => false,
            ])
            ->add('pseudo', TextType::class, [
                'required' => false,
                'attr' => [
                    'pattern' => false
                ]])
                ->add('dateNaissance',DateType::class, [
                    'html5' => true,
                    'widget' =>'single_text',
                    'format' => 'yyyy-MM-dd'
                ])

                ->add('_token', HiddenType::class, [
                    'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
                   ])
                   
                ->add('captcha', Recaptcha3Type::class, [
                    'constraints' => new Recaptcha3(),
                    'action_name' => 'User',
                ])
                 ->add('photoFile', VichImageType::class, [
                    'required' => false,
                    'label' => 'Photo', 
                    'allow_delete' => false,
                    'download_uri' => false,
                    'image_uri' => false,
                    'constraints' => [
                        new File([
                            'maxSize' => '4M',
                            'maxSizeMessage' =>'S\'il vous plait téléchargez une image valide 4mo maxi',
                            'mimeTypes' => [
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                            ],
                            'mimeTypesMessage' => 'S\'il vous plait téléchargez une image valide JPG ou PNG ou Gif ',
                        ])
                    ]
                ])
                ;
                
                if ( $options['admin'] == false ){
                    // Afficher les mots de passe
                    // Ne pas afficher le role
                    $builder
                    ->add('password', RepeatedType::class, [
                        'type' => PasswordType::class,
                        'required' =>false,
                        'first_options' => [
                            'label' => 'Mot de passe'
                        ],
                        'second_options' => [
                            'label' => 'Confirmez votre Mot de Passe'
                        ],
                        'invalid_message' => 'Le mot de passe et la confirmation doivent être identiques'
                        ])
                        ->add('cgv',CheckboxType::class,[
                            'required' => true,
                            'label' => ' en cochant la case j\'accepte les conditions générales de vente du site et la charte ',
                        ])
                ;
            }else {
                // on affiche l'input role
                // on enlève l'input mot de passe
                $builder
                    ->add("roles", ChoiceType::class, [
                        'choices' => [
                            'Utilisateur' => "ROLE_USER",
                            'Administrateur' => "ROLE_ADMIN"
                        ],
                        'multiple' => true,
                        'expanded' => true
                    ])
                ;
            }

          
             
            //  $builder
            //    ->add('trouveurObjet',EntityType::class,[
            //     'class' => TrouveurObjet::class,
            //     'choice_label' => 'idUser'
            //    ])
             // ->add('demandeurObjet')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'admin' => false
        ]);
    }
}
