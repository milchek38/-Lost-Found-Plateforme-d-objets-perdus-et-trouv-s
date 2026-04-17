<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;

class UserEditEPType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('email', EmailType::class, [
            'required' => false,
        ])
            // ->add('roles')
            // ->add('password')
            // ->add('nom')
            // ->add('prenom')
        ->add('pseudo', TextType::class, [
            'required' => false,
            'attr' => [
            'pattern' => false
        ]])

        ->add('captcha', Recaptcha3Type::class, [
            'constraints' => new Recaptcha3(),
            'action_name' => 'User',
        ])

        ->add('_token', HiddenType::class, [
            'mapped' => false, // Le champ n'est pas mappé à l'entité AnnonceTrouve
           ])
            // ->add('dateNaissance')
            // ->add('photo_profil')
            // ->add('maj')
            // ->add('trouveurObjet')
            // ->add('demandeurObjet')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
