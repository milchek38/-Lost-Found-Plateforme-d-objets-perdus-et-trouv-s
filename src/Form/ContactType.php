<?php

namespace App\Form;

use App\Entity\Contact;
use Symfony\Component\Form\AbstractType;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom',TextType::class,[
                'constraints' => [
                    new Length([
                        'max' => 100,
                        'maxMessage' => 'Le champ "{{ value }}" ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('prenom',TextType::class,[
                'constraints' => [
                    new Length([
                        'max' => 100,
                        'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                  ],
                ])
            ->add('email',EmailType::class,[
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                  ],
            ])
            ->add('objet',TextType::class,[
                'constraints' => [
                    new Length([
                        'max' => 100,
                        'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                   ],
                  ])

            ->add('captcha', Recaptcha3Type::class, [
                    'constraints' => new Recaptcha3(),
                    'action_name' => 'Contact',
                ])

                ->add('_token', HiddenType::class, [
                    'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
                   ])    

            ->add('message',TextareaType::class,[
                'label' => 'écrivez votre message',
               'attr' =>['rows' =>'8','placeholder' =>' n\'oubliez pas d\'indiquer le numéro d\'annonce et le type (annonceRecherche ou annonceTrouve) '],
               'constraints' => [
                new Length([
                    'max' => 2000,
                    'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                ]),
               ],
               
               
           ])      
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contact::class,
        ]);
    }
}
