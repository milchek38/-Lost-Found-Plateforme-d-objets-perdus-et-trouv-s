<?php

namespace App\Controller;

use App\Service\SendMailService;
use App\Repository\UserRepository;
use App\Form\ResetPasswordFormType;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\ResetPasswordRequestFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Csrf\TokenGenerator\TokenGeneratorInterface;



class SecurityController extends AbstractController
{
    #[Route(path: '/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
         if ($this->getUser()) {
             return $this->redirectToRoute('app_front');
          }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/connexion.html.twig', ['last_username' => $lastUsername, 'error' => $error,
        'recaptcha_key' => $_ENV['RECAPTCHA3_KEY']
    ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/oubli-pass', name:'forgotten-password')]
    public function forgottenPassword(Request $request, UserRepository $userRepository, TokenGeneratorInterface $tokenGenerator, EntityManagerInterface $entitymManager, SendMailService $mail)
    {
       $form = $this->createForm(ResetPasswordRequestFormType::class);

       $form->handleRequest($request);

       if($form->isSubmitted() && $form->isValid()){
         //on va chercher l'utilisateur par son email
         $user = $userRepository->findOneByEmail($form->get('email')->getData());

         // On vérifie si on a un utilisateur
         if ($user) {
            // On génère un token de réinitialisation
            $token = $tokenGenerator->generateToken();
            $user->setResetToken($token);
            $entitymManager->persist($user);
            $entitymManager->flush();

            // On génere un lien de réinitialisation du mot passse
            $url = $this->generateUrl('reset_pass', ['token' => $token],UrlGeneratorInterface::ABSOLUTE_URL);

            // On crée les données du mail
            $context = compact('url', 'user');

            //Envoit du mail
            $mail->send(
                'contact@hubperdutrouve.com',
                $user->getEmail(),
                'Réinitialisation de mot de passe',
                'password_reset',
                $context
            );

            $this->addFlash('success','Email envoyé avec succès');
            return $this->redirectToRoute('app_front');
            
         }else{
                //$ user est null
               $this->addFlash('danger', 'un problème est survenu');
               return $this->redirectToRoute('app_front');
         }
        
       }

        return $this->render('security/reset_password_request.html.twig',[
            'requestPassForm' => $form->createView()
        ]);
    }

    #[Route('/oubli-pass/{token}', name:'reset_pass')]
     public function resetPass(string $token, Request $request, UserRepository $usersRepository, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher ) 

     {
        //on vérifie si on na  ce token dans la basse
        $user = $usersRepository->findOneByResetToken($token);
        

        if ($user) {
            $form = $this->createForm(ResetPasswordFormType::class);

            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                //On efface le token
                $user->setResetToken('');
                $user->setPassword(
                 $passwordHasher->hashPassword(
                    $user,
                    $form->get('password')->getData()
                 )
                );
                $entityManager->persist($user);
                $entityManager->flush();

                $this->addFlash('success', 'Mot de passe changé avec succes');
                return $this->redirectToRoute('app_front');
            }

            return $this->render('security/reset_password.html.twig',[
                'passForm' => $form->createView()
            ]);
            
        }
        $this->addFlash('danger', 'Jeton invalide');
        return $this->redirectToRoute('app_front');

     }
}