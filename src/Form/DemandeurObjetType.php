<?php

namespace App\Form;


use App\Entity\DemandeurObjet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;



class DemandeurObjetType extends AbstractType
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
            //->add('idAdresse')
            // ->add('idUser')



            // ->add('pays')
            // pemier possibliter je fait se code sa fait un choix qui mindique les choix du tableaux 
            ->add('pays', ChoiceType::class, [
                'choices' => $choices,
                'placeholder' => 'Sélectionnez un pays',
            ])

            // ->add('pays', EuropeanCountries::class, [
            //     'choices' => getEuropeanCountries(), 
            //     'placeholder' => 'Sélectionnez un pays',
            // ])

            // deuxieme possibiliter je fait une contrinte ou le mec doit écrire un pays exystant

            // ->add('pays', TextType::class, [
            //     'constraints' => [
            //         new Country(),
            //     ],
            // ])
            ->add('rue',TextType::class,[
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                    ]),
                   ],
                  ])
            ->add('ville',TextType::class,[
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le champ  ne doit pas dépasser {{ limit }} caractères.',
                      ]),
                    ],
                   ])

             ->add('_token', HiddenType::class, [
                    'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
                   ])      

       

            ->add('codePostal',TextType::class,[
              'label' => 'Code postal',
              'constraints' => [
                new Regex([
                    'pattern' => '/^\d+$/',
                    'message' => 'Le champ "{{ value }}" ne doit contenir que des chiffres.',
                ]),
              ],
            ])

          
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DemandeurObjet::class,
        ]);
    }
}
