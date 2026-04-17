<?php

namespace App\Form;

use App\Data\SearchData;
use App\Entity\SousCategorie;
use Doctrine\ORM\EntityRepository;
use symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class SearchForm extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
       
        $builder
           ->add('q', TextType::class,[
               'label' => false,
               'required' => false,
               'attr' =>[
                   'placeholder' => 'mot clé exemple: France'
               ],
               'row_attr' => array(
                'class' => 'teste'
            )

               ])

               ->add('sousCategorie', EntityType::class, [
                'class' => SousCategorie::class,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('sc')
                        ->orderBy('sc.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'label' => 'Choisir une sous-catégorie',
                'required' => false,
                'group_by' => function (SousCategorie $sousCategorie) {
                    return $sousCategorie->getCategorie()->getNom();
                },
                // 'expanded' => true,
                 'multiple' => true,
                 'row_attr' => array(
                    'overflow' => 'hidden',
                    'min-heigth' => '200px',
                    'rows' =>  15,
                    
                )
            ]);

        
           
               

    }


    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
          'data_class' => SearchData::class,
          'method' => 'Get',
          'csrf_protection' => true
        ]);
    }

    public function getBlockPrefix()
    {
        return '';
    }

}