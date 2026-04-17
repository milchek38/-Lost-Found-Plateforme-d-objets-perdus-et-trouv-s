<?php

namespace App\Form;

use App\Entity\SousCategorie;
use App\Entity\AnnonceRecherche;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Vich\UploaderBundle\Form\Type\VichImageType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;


class AnnonceRechercheType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $choices = [
            'Albanie(AL)' => 'Albanie',
            'Allemagne(DE)' => 'Allemagne',
            'Andorre(AD)' => 'Andorre',
            'Autriche(AT)' => 'Autriche',
            'Belgique(BE)' => 'Belgique',
            'Bosnie(BA)' => 'Bosnie',
            'Bulgarie(BG)' => 'Bulgarie',
            'Canada(CA)' => 'Canada',
            'Chypre(CY)' => 'Chypre',
            'Croatie(HR)' => 'Croatie',
            'Danemark(DK)' => 'Danemark',
            'Espagne(ES)' => 'Espagne',
            'Estonie(EE)' => 'Estonie',
            'États-Unis(US)' => 'États-Unis',
            'Finlande(FI)' => 'Finlande',
            'France(FR)' => 'France',
            'Grèce(GR)' => 'Grèce',
            'Hongrie(HU)' => 'Hongrie',
            'Irlande(IE)' => 'Irlande',
            'Islande(IS)' => 'Islande',
            'Italie(IT)' => 'Italie',
            'Lettonie(LV)' => 'Lettonie',
            'Lituanie(LT)' => 'Lituanie',
            'Luxembourg(LU)' => 'Luxembourg',
            'Malte(MT)' => 'Malte',
            'Monaco(MC)' => 'Monaco',
            'Norvège(NO)' => 'Norvège',
            'Pays-Bas(NL)' => 'Pays-Bas',
            'Pologne(PL)' => 'Pologne',
            'Portugal(PT)' => 'Portugal',
            'République tchèque(CZ)' => 'République tchèque',
            'Roumanie(RO)' => 'Roumanie',
            'Royaume-Uni(GB)' => 'Royaume-Uni',
            'Russie(RU)' =>  "Russie",
            'Serbie(RS)' => 'Serbie',
            'Slovaquie(SK)' => 'Slovaquie',
            'Slovénie(SI)' => 'Slovénie',
            'Suède(SE)' => 'Suède',
            'Suisse(CH)' => 'Suisse',
            'Ukraine(UA)' => 'Ukraine',
        ];


        $builder
            
            ->add('titre',TextType::class,[
                'constraints' => [
                    new Length([
                        'max' => 150,
                        'maxMessage' => 'Le champ "{{ value }}" ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                ]
            ]) 
            ->add('adresseLieu',TextType::class,[
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le champ "{{ value }}" ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                ],
                'label' => 'Lieu vu pour la dernière fois'
            ])
            ->add('departement',TextType::class,[
                'label' => 'Département',
                'constraints' => [
                    new Regex([
                        'pattern' => '/^\d+$/',
                        'message' => 'Le champ "{{ value }}" ne doit contenir que des chiffres.',
                    ]),
                ],
            ])
            ->add('pays', ChoiceType::class, [
                'choices' => $choices,
                'placeholder' => 'Sélectionnez un pays',
            ])
            ->add('texte',TextareaType::class,[
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le champ "{{ value }}" ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                ],
                 'label' => 'Décrivez le maximum possible ce que vous recherchez',
                'attr' =>['rows' =>'8']
            ])

            ->add('_token', HiddenType::class, [
                'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
               ])

            ->add('photoFile',VichImageType::class,[
                'required' => false,
                'label' => 'Photo (image limitée à 4mo)',
                'allow_delete' => false,
                'download_uri' => false,
                'image_uri' => true,
                'constraints' => [
                    new File([
                        'maxSize' => '4M',
                        'maxSizeMessage' =>'S\'il vous plait téléchargez une image valide 4mo maxi' ,
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'S\'il vous plait téléchargez une image valide JPG ou PNG ou Gif ',
                    ])
                ]

            ])
            // ->add('maj')
            // ->add('datePublication')
           
        //  rajout du 03/04 marche
        
        ->add('sousCategorie', EntityType::class, [
            'class' => SousCategorie::class,
            'query_builder' => function (EntityRepository $er) {
                return $er->createQueryBuilder('sc')
                    ->orderBy('sc.nom', 'ASC');
            },
            'choice_label' => 'nom',
            'placeholder' => 'Choisir une sous-catégorie',
            'group_by' => function (SousCategorie $sousCategorie) {
                return $sousCategorie->getCategorie()->getNom();
            },
        ])



        // fin du rajout 03/04/
        ->add('prix',IntegerType::class,[
            'required' => false,
            // 'label' => 'false',
            'help' => 'Euros'
        ]);

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        // rajout de potentiellment marcher
        // $resolver->setRequired('categorie');
        // fint de rajout de potentiellement marcher
        $resolver->setDefaults([
            'data_class' => AnnonceRecherche::class,
        ]);
    }
}
