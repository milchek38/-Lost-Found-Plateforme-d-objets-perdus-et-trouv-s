<?php

namespace App\Controller\Front;

use App\Entity\User;
use App\Form\UserType;
use App\Entity\Contact;
use App\Data\SearchData;
use App\Form\SearchForm;
use App\Form\ContactType;
use App\Form\UserEditEPType;
use App\Entity\AnnonceTrouve;
use App\Entity\TrouveurObjet;
use App\Entity\DemandeurObjet;
use App\Form\TrouveurEditType;
use App\Form\AnnonceTrouveType;
use App\Form\DemandeurEditType;
use App\Form\TrouveurObjetType;
use App\Entity\AnnonceRecherche;
use App\Form\DemandeurObjetType;
use App\Security\FormProtection;
use App\Form\TrouveurEditRibType;
use App\Form\AnnonceRechercheType;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\TransactionRepository;
use App\Repository\NotificationRepository;
use App\Repository\AnnonceTrouveRepository;
use App\Repository\TrouveurObjetRepository;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\DemandeurObjetRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\AnnonceRechercheRepository;
use App\Repository\MessageRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;




class FrontController extends AbstractController
{
    #[Route('/', name: 'app_front')]
    public function index(NotificationRepository $notificationRepository, RequestStack $requestStack,MessageRepository $messageRepository): Response
    {
        
        
        
        $nombreNotif = 0;
        $nombreMessages = 0;
        
        if ($this->getUser()) {
            
            $user = $this->getUser();
        

            // ----------   nombre de notification 
            $notifications = $notificationRepository->findBy(['idUser' => $user->getId(),'statut'=>0],['id' => 'DESC']);
            $nombreNotif = sizeof($notifications);

            
            
            $session = $requestStack->getCurrentRequest()->getSession();
            $session->set('nombreNotif', $nombreNotif);

         //----------   nombre de message 

          


            $messages = $messageRepository->findBy(['idDestinataire' => $user,'statut'=>0],['id' => 'DESC']);
            $nombreMessages = sizeof($messages);

            
            
            // $session = $requestStack->getCurrentRequest()->getSession();
            $session->set('nombreMessages', $nombreMessages);

        }



            
            // $validation = $transactionRepository->findOneBy(['idUser' => $user->getId(),'statut'=>'En attente de validation']);
            
            // $session = $requestStack->getCurrentRequest()->getSession();
            
            // if (null!= $validation) {
            //     $session->set('validation',true);
            //     $session->set('idTransaction',$validation->getId());           
            // }else {
            //     $session->set('validation',false);
            // }
        
            
            
   
        return $this->render('front/index.html.twig', [
            'controller_name' => 'FrontController',
            
        ]);
    }



       // -------------------------------------- Route Présentation
       #[Route('/presentation', name: 'app_presentation')]
       public function presentation(): Response
       {
         
          
         return $this->render('front/presentation.html.twig');
       }

      // -------------------------------------- Route pour Créer un utiltilisateur 
    #[Route('/inscription', name: 'inscription')]
    public function inscription(Request $request, UserPasswordHasherInterface $encoder, EntityManagerInterface $manager, CsrfTokenManagerInterface $csrfTokenManager)
    {
        // Créer un utilisateur
        $user = new User();
        // Créer le formulaire
        $form = $this->createForm(UserType::class, $user);
        // remplir le formulaire avec les données
        $form->handleRequest($request);

        // Protection des champs du formulaire
        
        
        // Soumettre le formulaire (vérification des champs)
        if ($form->isSubmitted() && $form->isValid()) {
            // hashage des données
            $password = $encoder->hashPassword($user, $user->getPassword());
            // on rentre le mdp hashé dans les données de l'utilisateur
            $user->setPassword( $password );
            // Envoyer en bdd
            $manager->persist($user);
            $manager->flush();
            // redirect après inscription

            $this->addFlash("success", "Vous avez bien été inscrit  !") ;
            return $this->redirectToRoute('app_front');
        }

        
        // échapper les données avant de les passer au formulaire
        $formData = $form->getData();
        $formData->setNom(htmlspecialchars($formData->getNom()));
        $formData->setPrenom(htmlspecialchars($formData->getPrenom()));
        $formData->setPseudo(htmlspecialchars($formData->getPseudo()));

        // return vers le template avec envoi du formulaire à la vue
        return $this->renderForm('front/inscription.html.twig', [
            'formUser' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
    }

    // ------------------------------------- Route pour Créer des Trouveur D'objet
    #[Route('/nouveauTrouveur', name: 'app_trouveur_objet_nouveau', methods: ['GET', 'POST'])]
    public function nouveautrouveur(Request $request, TrouveurObjetRepository $trouveurObjetRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

          $user = $this->getUser();

          $trouveurObjet = $trouveurObjetRepository->findOneBy(['idUser' => $user]);

          if (null != $trouveurObjet ) {
            // Le demandeur est déjà enregistré, vous pouvez afficher un message d'erreur ou rediriger vers une autre page.
            $this->addFlash("danger", "Vous êtes déja  inscrit en tant que trouveur d'objet  !") ;
            return $this->redirectToRoute('app_front');
        }

        $trouveurObjet = new TrouveurObjet();
        $form = $this->createForm(TrouveurObjetType::class, $trouveurObjet);
        $form->handleRequest($request);

        // Protection des champs du formulaire
         FormProtection::protectFormFields($form);

        if ($form->isSubmitted() && $form->isValid()) {
             $trouveurObjet->setIdUser($this->getUser());
            $trouveurObjetRepository->save($trouveurObjet, true);


            $this->addFlash("success", " Bravo vous êtes maintenant inscrit en tant que Trouveur d'objet!") ;
            return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('front/nouveauTrouveur.html.twig', [
            'trouveur_objet' => $trouveurObjet,
            'formTrouveur' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
    }
    

  
    

     // -------------------------- Route pour Créer  les Demandeur D'objet 

     #[Route('/nouveauDemandeur', name: 'app_demandeur_objet_nouveau', methods: ['GET', 'POST'])]
    public function nouveaudemandeur(Request $request, DemandeurObjetRepository $demandeurObjetRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

          $user = $this->getUser();

          $demandeurObjet = $demandeurObjetRepository->findOneBy(['idUser' => $user]);

          if (null != $demandeurObjet ) {
            // Le demandeur est déjà enregistré, vous pouvez afficher un message d'erreur ou rediriger vers une autre page.
            $this->addFlash("danger", "Vous êtes déja  inscrit en tant que demandeur d'objet  !") ;
            return $this->redirectToRoute('app_front');
        }
        
        $demandeurObjet = new DemandeurObjet();
        $form = $this->createForm(DemandeurObjetType::class, $demandeurObjet);
        $form->handleRequest($request);
         
  
        // Protection des champs du formulaire
        FormProtection::protectFormFields($form);

        if ($form->isSubmitted() && $form->isValid()) {
            $demandeurObjet->setIdUser($this->getUser());
            $demandeurObjetRepository->save($demandeurObjet, true);

            return $this->redirectToRoute('app_creerRecherche', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('front/nouveauDemandeur.html.twig', [
            'demandeur_objet' => $demandeurObjet,
            'formDemandeur' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
            
        ]);
    }

   

     // -------------------------------- Route des Profil
     #[IsGranted("ROLE_USER")]
     #[Route('/profil', name: 'profil')]
     public function profil(TrouveurObjetRepository $trouveurObjetRepository, DemandeurObjetRepository $demandeurObjetRepository,AnnonceTrouveRepository $annonceTrouveRepository, AnnonceRechercheRepository $annoncesRechercheRepository)
     {
         // On limite l'accès à la page uniquement à une personne connecté.
         if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

         $user = $this->getUser(); 

         
         $trouveur = $trouveurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);


         $demandeur = $demandeurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);
         
        $annoncesTrouve = null;

        $annoncesRecherche = null;

         $nombreTrouveur = 0;

         $nombreDemandeur = 0;


         if (null != $trouveur) {
             $annoncesTrouve = $annonceTrouveRepository->findBy(['trouveurObjet' => $trouveur->getId()],['id' => 'DESC']);
             $nombreTrouveur = sizeof($annoncesTrouve);
            //  dd($nombre);
         }  
         
         if (null != $demandeur) {
            $annoncesRecherche = $annoncesRechercheRepository->findBy(['demandeurObjet' => $demandeur->getId()],['id' => 'DESC']);
            $nombreDemandeur = sizeof($annoncesRecherche);
            //dd($nombre);
        }  


         return $this->render('front/profil.html.twig',[
            'user' => $user,
            'trouveur' => $trouveur,
            'demandeur' => $demandeur,
            'nombreTrouveur' => $nombreTrouveur,
            'nombreDemandeur' => $nombreDemandeur,
            'annoncesTrouve' => $annoncesTrouve,
            'annoncesRecherche' => $annoncesRecherche,
         ]);
     }

    // ---------------------------- route editer profil adresse
     #[IsGranted("ROLE_USER")]
     #[Route('/profil/editer/adresse', name: 'profilEdit')]
     public function profilEditerAdresse(TrouveurObjetRepository $trouveurObjetRepository, DemandeurObjetRepository $demandeurObjetRepository, Request $request, EntityManagerInterface $manager, CsrfTokenManagerInterface $csrfTokenManager)
     {
         // On limite l'accès à la page uniquement à une personne connecté.
         if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

         $user = $this->getUser(); 

         
         $trouveur = $trouveurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);


         $demandeur = $demandeurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);

           

           if (null != $trouveur) {
            $form = $this->createForm(TrouveurEditType::class, $trouveur);
           }elseif (null != $demandeur) {
            $form = $this->createForm(DemandeurEditType::class, $demandeur);
           }else {
            $this->addFlash("alert", " Merci de créer une annonce recherche ou trouver pour créer votre adresse !.") ;
            return $this->redirectToRoute('app_front');
           }
          
           
        // remplir le formulaire avec les données
        $form->handleRequest($request);
  
       
        
        // Protection des champs du formulaire
         FormProtection::protectFormFields($form);

        // Soumettre le formulaire (vérification des champs)
        if ($form->isSubmitted() && $form->isValid()) {
            // Envoyer en bdd
            $manager->persist($user);
            $manager->flush();
            // redirect après inscription

            $this->addFlash("success", "Vous avez bien modifié votre adresse  !") ;
            return $this->redirectToRoute('app_front');
        }


        // return vers le template avec envoi du formulaire à la vue
        return $this->renderForm('front/profilEdit.html.twig', [
            'formProfil' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
      
     }

    //  -------------------------------------- route editer profil pseudo et email
     #[IsGranted("ROLE_USER")]
     #[Route('/profil/editer/emailPseudo', name: 'profilEditEP')]
     public function profilEdite(Request $request, EntityManagerInterface $manager, CsrfTokenManagerInterface $csrfTokenManager )
     {
         // On limite l'accès à la page uniquement à une personne connecté.
         if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

         $user = $this->getUser(); 

         
         $form = $this->createForm(UserEditEPType::class, $user);

            
        // remplir le formulaire avec les données
        $form->handleRequest($request);

        
        // Protection des champs du formulaire
        FormProtection::protectFormFields($form);

        // Soumettre le formulaire (vérification des champs)
        if ($form->isSubmitted() && $form->isValid()) {
            // Envoyer en bdd
            $manager->persist($user);
            $manager->flush();
            // redirect après inscription

            $this->addFlash("success", "Vous avez bien modifié votre pseudo et email !") ;
            return $this->redirectToRoute('app_front');
        }


        // return vers le template avec envoi du formulaire à la vue
        return $this->renderForm('front/profilEditEP.html.twig', [
            'ProfilEditEP' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);

     }
         //  -------------------------------------- route editer profil Rib.

     #[IsGranted("ROLE_USER")]
     #[Route('/profil/editer/rib', name: 'profilEditRib')]
     public function profilEditRib(Request $request, EntityManagerInterface $manager, CsrfTokenManagerInterface $csrfTokenManager )
     {
         // On limite l'accès à la page uniquement à une personne connecté.
         if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

         $trouveur = $this->getUser()->getTrouveurObjet(); 

         
         $form = $this->createForm(TrouveurEditRibType::class, $trouveur);

            
        // remplir le formulaire avec les données
        $form->handleRequest($request);

        
        // Protection des champs du formulaire
        FormProtection::protectFormFields($form);

        // Soumettre le formulaire (vérification des champs)
        if ($form->isSubmitted() && $form->isValid()) {
            // Envoyer en bdd
            $manager->persist($trouveur);
            $manager->flush();
            // redirect après inscription

            $this->addFlash("success", "Vous avez bien modifié votre Rib !") ;
            return $this->redirectToRoute('app_front');
        }


        // return vers le template avec envoi du formulaire à la vue
        return $this->renderForm('front/profilEditRib.html.twig', [
            'ProfilEditRib' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
        
     }

      //  -------------------------------------- Route mes annonce Recherche profil
     #[IsGranted("ROLE_USER")]
     #[Route('/profil/Annonces/Recherche', name: 'profilAnnonceRecherche')]
      public function profilRecherche(AnnonceRechercheRepository $annonceRechercheRepository, DemandeurObjetRepository $demandeurObjetRepository,): Response
      {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }


        $demandeur = $demandeurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);
        

        $annoncesRecherche = $annonceRechercheRepository->findBy(['demandeurObjet'=>$demandeur],['datePublication' => 'DESC']);

       
        

        return $this->render('front/profilAnnonceRecherche.html.twig', [
            'annoncesRecherche' => $annoncesRecherche,
            
        ]);
        
      }

      //---------------------------------------- Route des détail des annonce Recherche dans Profil
      #[IsGranted("ROLE_USER")]
      #[Route('/profil/annonceRecherche/{id}', name: 'voir_profilannonceRecherche')]
    public function voirProfilAnnonceRecherche(AnnonceRecherche $annonceRecherche,TransactionRepository $transactionRepository)
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

          $transaction = $transactionRepository->findOneBy(['id' => $annonceRecherche->getTransaction()]);
        

        return $this->render("front/voirProfilAnnonceRecherche.html.twig", [
            'annonceRecherche' => $annonceRecherche,
            'transaction' => $transaction
        ]);
    }


    // ______________________--------------------------------Route pour Supprimer les annonce recherche dans profil

    #[Route('/profil/annonceRecherche/Supprimer/{id}', name: 'profil_front_annonce_recherche_delete', methods: ['POST'])]
    public function delete(Request $request, AnnonceRecherche $annonceRecherche, AnnonceRechercheRepository $annonceRechercheRepository, EntityManagerInterface $entityManager): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }



        if ($this->isCsrfTokenValid('delete'.$annonceRecherche->getId(), $request->request->get('_token'))) {
            $annonceRechercheRepository->remove($annonceRecherche, true);
            $entityManager->flush();
        }
              
        $this->addFlash("success", "Vous avez bien Supprimer votre annonce Recherche !") ;
        return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
    }






      //-----------------------------------------Route modifier l'annonce Recherche dans Profil
      #[IsGranted("ROLE_USER")]
      #[Route('/profil/annonceRechercheEdit/{id}', name: 'edit_profilannonceRecherche')]
      public function EditProfilAnnonceRecherche(Request $request, EntityManagerInterface $manager, AnnonceRecherche $annonceRecherche, CsrfTokenManagerInterface $csrfTokenManager)
      {
         // On limite l'accès à la page uniquement à une personne connecté.
         if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

       

         
         $form = $this->createForm(AnnonceRechercheType::class, $annonceRecherche);

            
        // remplir le formulaire avec les données
        $form->handleRequest($request);

        // Protection des champs du formulaire
        // FormProtection::protectFormFields($form);

        // Soumettre le formulaire (vérification des champs)
        if ($form->isSubmitted() && $form->isValid()) {
            // Envoyer en bdd
            $manager->persist($annonceRecherche);
            $manager->flush();
            // redirect après inscription

            $this->addFlash("success", "Vous avez bien modifié votre Annonce!") ;
            return $this->redirectToRoute('app_front');
        }

        
        // échapper les données avant de les passer au formulaire
        $formData = $form->getData();
        $formData->setTitre(htmlspecialchars($formData->getTitre()));
        $formData->setAdresseLieu(htmlspecialchars($formData->getAdresseLieu()));
        $formData->setPays(htmlspecialchars($formData->getPays()));
        $formData->setTexte(htmlspecialchars($formData->getTexte()));

       

          return $this->renderform("front/editProfilAnnonceRecherche.html.twig", [
              'formannonceRecherche' => $form,
              'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
          ]);
      }

      //---------------------------------------- Route des détail des annonce Trouve dans Profil
      #[IsGranted("ROLE_USER")]
      #[Route('/profil/annonceTrouve/{id}', name: 'voir_profilannonceTrouve')]
    public function voirProfilAnnonceTrouve(AnnonceTrouve $annonceTrouve,TransactionRepository $transactionRepository)
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

          $transaction = $transactionRepository->findOneBy(['id' => $annonceTrouve->getTransaction()]);
        
        

        

        return $this->render("front/voirProfilAnnonceTrouve.html.twig", [
            'annonceTrouve' => $annonceTrouve,
            'transaction' => $transaction
        ]);
    }


    // _____________________--------------------Route pour supprimer les annonce trouve  dans profil 


     
    #[Route('/profil/annonceTrouve/supprimer/{id}', name: 'profil_front_annonce_trouve_delete', methods: ['POST'])]
    public function deleteProfilTrouve(Request $request, AnnonceTrouve $annonceTrouve, AnnonceTrouveRepository $annonceTrouveRepository, EntityManagerInterface $entityManager): Response
    { 
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }


        if ($this->isCsrfTokenValid('delete'.$annonceTrouve->getId(), $request->request->get('_token'))) {
            $annonceTrouveRepository->remove($annonceTrouve, true);
            $entityManager->flush();
        }
              
        $this->addFlash("success", "Vous avez bien Supprimé votre annonce Trouve !") ;
        return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
    }


      
      //-----------------------------------------Route modifier l'annonce Trouver dans Profil
      #[IsGranted("ROLE_USER")]
      #[Route('/profil/annonceTrouveEdit/{id}', name: 'edit_profilannonceTrouve')]
      public function EditProfilAnnonceTrouve(Request $request, EntityManagerInterface $manager, AnnonceTrouve $annonceTrouve, CsrfTokenManagerInterface $csrfTokenManager)
      {
         // On limite l'accès à la page uniquement à une personne connecté.
         if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

       

         
         $form = $this->createForm(AnnonceTrouveType::class, $annonceTrouve);

            
        // remplir le formulaire avec les données
        $form->handleRequest($request);

        
        // Protection des champs du formulaire
        // FormProtection::protectFormFields($form);

        // Soumettre le formulaire (vérification des champs)
        if ($form->isSubmitted() && $form->isValid()) {
            // Envoyer en bdd
            $manager->persist($annonceTrouve);
            $manager->flush();
            // redirect après inscription

            $this->addFlash("success", "Vous avez bien modifié votre Annonce!") ;
            return $this->redirectToRoute('app_front');
        }

           $formData = $form->getData();
           $formData->setTitre(htmlspecialchars($formData->getTitre()));
           $formData->setAdresseLieu(htmlspecialchars($formData->getAdresseLieu()));
           $formData->setPays(htmlspecialchars($formData->getPays()));
           $formData->setText(htmlspecialchars($formData->getText()));

       

          return $this->renderform("front/editProfilAnnonceTrouve.html.twig", [
              'formannonceTrouve' => $form,
              'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue(),
          ]);
      }



       //  -------------------------------------- Route mes annonce Trouver profil
       #[IsGranted("ROLE_USER")]
       #[Route('/profil/Annonces/Trouve', name: 'profilAnnonceTrouve')]
        public function profilTrouve(AnnonceTrouveRepository $annonceTrouveRepository, TrouveurObjetRepository $trouveurObjetRepository,): Response
        {
            if (!$this->getUser()) {
                return $this->redirectToRoute('app_login');
              }
    
  
          $trouveur = $trouveurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);
          
  
          $annoncesTrouve = $annonceTrouveRepository->findBy(['trouveurObjet'=>$trouveur],['datePublication' => 'DESC']);
          return $this->render('front/profilAnnonceTrouve.html.twig', [
              'annoncesTrouve' => $annoncesTrouve,
          ]);
          
        }
        






     // ----------------------------------- Route des annonce Rechercher
     #[Route('/AnnonceRecherche', name: 'app_recherche')]
    public function recherche(AnnonceRechercheRepository $annonceRechercheRepository, Request $request, PaginatorInterface $paginator): Response
    {

 

       $data = new SearchData();
       $form = $this->createForm(SearchForm::class, $data);
       $form->handleRequest($request);
    //    $annonceRecherche = $annonceRechercheRepository->findSearch($data);

        // $annoncesRecherche = $annonceRechercheRepository->findBy([],['datePublication' => 'DESC']);

        $queryBuilder = $annonceRechercheRepository->createQueryBuilder('a')
        ->orderBy('a.id', 'DESC');


        
        // if ($form->isSubmitted() && $form->isValid()) {
        //     $annoncesRechercheSearch = $annonceRechercheRepository->findSearch($data);
        // } else {
        //     $annoncesRechercheSearch = $annonceRechercheRepository->findAll();
        // }.

        if ($form->isSubmitted() && $form->isValid()) {
            $queryBuilder = $annonceRechercheRepository->findSearch($data);
        }
        

        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );
    
         


        return $this->render('front/annonceRecherche.html.twig', [
            // 'annoncesRechercheSearch' => $annoncesRechercheSearch,
            'form' =>$form->createView(),
            'pagination' => $pagination
            
        ]);
    }


     //------------------------------- Route des détail des annonce Rechercher
    #[Route('/annonceRecherche/{id}', name: 'voir_annonceRecherche')]
    public function voirannonceRecherche(AnnonceRecherche $annonceRecherche)
    {
          $statut = null;
        if (null != $annonceRecherche->getTransaction()) {
               $statut = $annonceRecherche->getTransaction()->getStatut();
           }
            // $transaction = $annonceRecherche->getTransaction();

            //  dd($transaction);
        
        return $this->render("front/voirannonceRecherche.html.twig", [
            'annonceRecherche' => $annonceRecherche,
            'statut'=> $statut,
        ]);
    }

    //----------------------------------------- Route des annonce Trouvéer 
    #[Route('/AnnonceTrouve', name: 'app_trouve')]
    public function trouve(AnnonceTrouveRepository $annonceTrouveRepository, Request $request,PaginatorInterface $paginator): Response
    {

        $data = new SearchData();
       $form = $this->createForm(SearchForm::class, $data);
       $form->handleRequest($request);
    //    $annonceRecherche = $annonceTrouveRepository->findSearch($data);

       
      $queryBuilder = $annonceTrouveRepository->createQueryBuilder('a')
      ->orderBy('a.id', 'DESC');


        // $annoncesRecherche = $annonceTrouveRepository->findBy([],['datePublication' => 'DESC']);


        if ($form->isSubmitted() && $form->isValid()) {
            $queryBuilder = $annonceTrouveRepository->findSearch($data);
        }
        

        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );
    

        
        // if ($form->isSubmitted() && $form->isValid()) {
        //     $annoncesTrouveSearch = $annonceTrouveRepository->findSearch($data);
        // } else {
        //     $annoncesTrouveSearch = $annonceTrouveRepository->findAll();
        // }

        // $annoncesTrouve = $annonceTrouveRepository->findBy([],['datePublication' => 'DESC']);
        return $this->render('front/annonceTrouve.html.twig', [
            'pagination' => $pagination,
            'form' =>$form->createView()
        ]);
    }

    
    //------------------------------------------Route des détail des annonce Trouver
    
    #[Route('/annonceTrouve/{id}', name: 'voir_annonceTrouve')]
    public function voirannonceTrouve(AnnonceTrouve $annonceTrouve)
    {
        $statut = null;
        if (null != $annonceTrouve->getTransaction()) {
               $statut = $annonceTrouve->getTransaction()->getStatut();
           }
     
        return $this->render("front/voirannonceTrouve.html.twig", [
            'annonceTrouve' => $annonceTrouve,
            'statut'=> $statut,
        
        ]);
    }


    //------------------------------------------- Route pour Créer les annonce Trouvéer
    #[Route('/CreerAnnonceTrouve', name: 'app_creertrouve')]
    public function creertrouve(Request $request, AnnonceTrouveRepository $annonceTrouveRepository,TrouveurObjetRepository $trouveurObjetRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        // On limite l'accès à la page uniquement à une personne connecté.
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }
    
        $trouveur = $trouveurObjetRepository->findOneBy(['idUser' => $this->getUser()->getId()], ['id' => 'DESC']);
    
        if (null == $trouveur) {
            return $this->redirectToRoute('app_trouveur_objet_nouveau', [], Response::HTTP_SEE_OTHER);
        }

    
        $annonceTrouve = new AnnonceTrouve();

        $form = $this->createForm(AnnonceTrouveType::class, $annonceTrouve);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $annonceTrouve->setDatePublication(new \DateTime())
                             //->setDemandeurObjet($this->getUser()->getId())
                              //->setDemandeurObjet($annonceRecherche->getDemandeurObjet())
                             ->setTrouveurObjet($trouveur)           
            ;

            $annonceTrouveRepository->save($annonceTrouve, true);

            $this->addFlash("success", "L'annonce Trouve a bien été ajoutée !.") ;

            return $this->redirectToRoute('app_trouve', [], Response::HTTP_SEE_OTHER);
        }
    
     
    
        // échapper les données avant de les passer au formulaire
        $formData = $form->getData();
        $formData->setTitre(htmlspecialchars($formData->getTitre()));
        $formData->setAdresseLieu(htmlspecialchars($formData->getAdresseLieu()));
        $formData->setPays(htmlspecialchars($formData->getPays()));
        $formData->setText(htmlspecialchars($formData->getText()));
    
        return $this->renderForm('front/nouveauTrouve.html.twig', [
            'formTrouve' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue(),
        ]);
    }

     // --------------------------------------------------- Route pour Créer les annonce Recherche
    #[Route('/CreerAnnonceRecherche', name: 'app_creerRecherche')]
     public function creerRecherche(Request $request, AnnonceRechercheRepository $annonceRechercheRepository,DemandeurObjetRepository $demandeurObjetRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
     {
        // On limite l'accès à la page uniquement à une personne connecté.
            if (!$this->getUser()) {
              return $this->redirectToRoute('app_login');
            }

          $demandeur = $demandeurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);

         if (null == $demandeur) {
              // créer un demandeur d'objet pour cette ligne
              return $this->redirectToRoute('app_demandeur_objet_nouveau', [], Response::HTTP_SEE_OTHER); 
           }

         $annonceRecherche = new AnnonceRecherche();
        //  $annonceRecherche->setCategorie($categorie);

         $form = $this->createForm(AnnonceRechercheType::class, $annonceRecherche,);

         $form->handleRequest($request);

         
        // // Protection des champs du formulaire
        // FormProtection::protectFormFields($form);
 
         if ($form->isSubmitted() && $form->isValid()) {
             $annonceRecherche->setDatePublication(new \DateTime())
                              //->setDemandeurObjet($this->getUser()->getId())
                               //->setDemandeurObjet($annonceRecherche->getDemandeurObjet())
                              ->setDemandeurObjet($demandeur)           
             ;
            
                
             $annonceRechercheRepository->save($annonceRecherche, true);

             $this->addFlash("success", "L'annonce Recherche a bien été ajoutée !.") ;

 
             return $this->redirectToRoute('app_recherche', [], Response::HTTP_SEE_OTHER);

         }
         
          // échapper les données avant de les passer au formulaire
          $formData = $form->getData();
          $formData->setTitre(htmlspecialchars($formData->getTitre()));
          $formData->setAdresseLieu(htmlspecialchars($formData->getAdresseLieu()));
          $formData->setPays(htmlspecialchars($formData->getPays()));
          $formData->setTexte(htmlspecialchars($formData->getTexte()));
 
         return $this->renderForm('front/nouveauRecherche.html.twig', [
             'annonce_recherche' => $annonceRecherche,
             'formRecherche' => $form,
             'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue(),
         ]);

    } 
    

    //    -------------------------------------------ROUTE pour les message Contact -----------------------------------------------


    #[Route('/ContactMessage', name: 'app_contact_new', methods: ['GET', 'POST'])]
    public function contact(Request $request, ContactRepository $contactRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        // Protection des champs du formulaire
        FormProtection::protectFormFields($form);
        

        if ($form->isSubmitted() && $form->isValid()) {
            $contactRepository->save($contact, true);

            return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('front/nouveauContact.html.twig', [
            'contact' => $contact,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue(),
        ]);
    }




    // ----------------------------  Route pour les filtrage 


    #[Route('/filtrage', name: 'annonces_rechercheFiltre', methods: ['GET', 'POST'])]
    public function annoncesRecherche(Request $request, AnnonceRechercheRepository $annonceRechercheRepository)
{
    
    $pays = $request->query->get('pays');
    $categorie = $request->query->get('categorie');

    
   $annoncesRecherche = $annonceRechercheRepository->findBy(['pays' => $pays, 'categorie' => $categorie], ['datePublication' => 'DESC']);

    return $this->render('annonces_recherche/index.html.twig', [
        'annoncesRecherche' => $annoncesRecherche,
        // 'paysList' => $paysList,
        // 'categoriesList' => $repository->findAllCategories(),
    ]);
}





    


    // -------------------------------------- -  Route a propos 

    #[Route('/apropos', name: 'app_apropos', methods: ['GET', 'POST'])]
    public function apropos(): Response
    {
      

        return $this->renderForm('front/footer/apropos.html.twig');
    }



    // -------------------------------------- Route Mentions legales
    #[Route('/mentionslegales', name: 'app_legales', methods: ['GET', 'POST'])]
    public function mentionsLegales(): Response
    {
      

        return $this->renderForm('front/footer/mentionsLegales.html.twig');
    }
    

      // -------------------------------------- Route Condition générale de vente 
      #[Route('/cgv', name: 'app_cgv', methods: ['GET', 'POST'])]
      public function cgv(): Response
      {
        
  
          return $this->renderForm('front/footer/cgv.html.twig');
      }
      

       // -------------------------------------- Route Chatre
       #[Route('/charte', name: 'charte', methods: ['GET', 'POST'])]
       public function charte(): Response
       {
         
   
           return $this->renderForm('front/footer/charte.html.twig');
       }

     
}
