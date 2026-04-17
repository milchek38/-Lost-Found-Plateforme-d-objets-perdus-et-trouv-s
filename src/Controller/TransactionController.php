<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Litige;
use App\Form\LitigeType;
use App\Entity\Transaction;
use App\Entity\Notification;
use App\Entity\AnnonceTrouve;
use App\Entity\AnnonceRecherche;
use App\Repository\LitigeRepository;
use App\Repository\TransactionRepository;
use App\Repository\NotificationRepository;
use App\Repository\AnnonceTrouveRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\AnnonceRechercheRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;

class TransactionController extends AbstractController
{
    // ------------------- --------------------  Route pour la validation de l'annonce recherche

   
    #[Route('/transaction/validation/{id}/{idExpediteur}', name: 'app_validation')]
       /**
      *  @ParamConverter("expediteur", class="App\Entity\User", options={"id" = "idExpediteur"})
      */
   
    public function index(Transaction $transaction, User $expediteur, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
      if (!$this->getUser()) {
        return $this->redirectToRoute('app_login');
      }
      // dd($transaction->getAnnonceRecherche());
      // dd($transaction->getIdCreateur());
           // Vérifier si l'utilisateur connecté est le créateur de la transaction
           if (null != $transaction->getAnnonceRecherche()) {
             if ($transaction->getIdCreateur() !== $this->getUser()->getId())  {
                  $this->addFlash("danger", "Vous n'avez pas le droit d'accéder à cette page");
                  return $this->redirectToRoute('app_front');
                }
                
                       if ($expediteur->getId() != $transaction->getIdCreateur()) {
                        // dd($expediteur);
                        $this->addFlash("danger", "Vous n'êtes pas popriétaire de cette transaction !");
                        return $this->redirectToRoute('app_front');
                       }
            
           }else {

            $destinataire = $transaction->getIdUser()->getId();

            if ($this->getUser()->getId() != $destinataire ) {
                $this->addFlash("danger", "Vous n'êtes pas autorisé à accéder à cette page !");
                return $this->redirectToRoute('app_front');
            }
             
              
               if ($expediteur->getId() != $destinataire ) {
                $this->addFlash("danger", "Vous n'êtes pas popriétaire de cette transaction !");
                return $this->redirectToRoute('app_front');
               }
           }
             

       if ($transaction->getStatut() == 'En attente de validation') {
         return $this->render('front/validation.html.twig', [
           'expediteur' => $expediteur,
           'transaction' => $transaction,
           'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue(),
           
         ]);
       }else if ($transaction->getStatut() == 'Validé' ) {
         $this->addFlash("danger", "Vous avez déja Validé la Transaction!") ;
         return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
       }else {
        $this->addFlash("danger", "Vous n'avez pas de transaction a valider") ;
        return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
       }

        
      



    }

    // -- ------------- --------------------- Route de validation fin de l'annonce recherche

    #[Route('/transaction/validation/fin', name: 'app_validationFin')]
    public function validationFin( Request $request, TransactionRepository $transactionRepository, NotificationRepository $notificationRepository): Response
    {
      if (!$this->getUser()) {
        return $this->redirectToRoute('app_login');
      }
  
      $idTransaction = $request->request->get('idTransaction');
            // dd($idTransaction);

           $transaction =  $transactionRepository->find($idTransaction);
           
        //  $notificationRepository->findBy(['idUser'=>$user->getId()],['id' => 'DESC']);
            // dd($transaction);
         $transaction->setStatut('Validé');

         $transactionRepository->save($transaction,true);  

      $this->addFlash("success", "Bravo vous avez réussi la validation !") ;

      // début de rajout notif pour la fin de validadiont 

        // ------------------------- Notif validation pour les chercheur
      if (null != $transaction->getAnnonceRecherche() ) {
        $annonceRecherche = $transaction->getAnnonceRecherche();
           
        $expediteur = $this->getUser(); 
        
        $destinataire = $transaction->getIdUser();
  
         
        $notification4= new Notification();
             
             
        $notification4->setDateDenvoi(new \DateTime())
        ->setContenu($expediteur->getPseudo(). "\n" .' a Validé votre annonce ' ."\n"  .$annonceRecherche->getTitre() . "\n" . " Numéro d'annonce ". $annonceRecherche->getId() ."\n"  .'vous allez recevoir votre paiement très prochainement a très bientôt merci' )
        ->setIdUser($destinataire)
        ->setIdExpediteur($expediteur->getId())
        ->setTypeNotif('information de validation')
        ->setNumeroAnnonceRecherche($annonceRecherche->getId())
        ->setStatut(0)
        ->setIdTransaction($transaction->getId())
        ;
        
        $notificationRepository->save($notification4,true);

        // ------------------------- Notif validation pour les trouveur 
      } else {

        $user = $this->getUser();   
              
        $annonceTrouve = $transaction->getAnnonceTrouve();


        $destinataire = $annonceTrouve->getTrouveurObjet()->getIdUser();

        
   $notification5 = new Notification();
  

   $notification5->setDateDenvoi(new \DateTime())
              ->setContenu($this->getUser()->getPseudo(). "\n" .' a Validé votre annonce ' ."\n"  .$annonceTrouve->getTitre() . "\n" . " Numéro d'annonce ". $annonceTrouve->getId() ."\n"  .'vous allez recevoir votre paiement très prochainement a très bientôt merci' )
                ->setIdUser($destinataire)
                ->setIdExpediteur($user->getId())
                ->setTypeNotif('information de  Validation')
                ->setNumeroAnnonceTrouve($annonceTrouve->getId())
                ->setStatut(0)
                ->setIdTransaction($transaction->getId())
                ;
   
     $notificationRepository->save($notification5,true);

      }

      
      
    // ---------- fin de rajout notif

      return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);

    }

    // ---------------------------------- -Route pour la demamnde paiement  l'annonce Recherche
    
    #[Route('/paiement/{id}/{idExpediteur}', name: 'app_paiement')]
     /**
      *  @ParamConverter("expediteur", class="App\Entity\User", options={"id" = "idExpediteur"})
      */
   
    public function demandePaiementRecherche(AnnonceRecherche $annonceRecherche , User $expediteur, TransactionRepository $transactionRepository): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

         $transactionValidation = $transactionRepository->findBy(['statut'=>'En attente de validation','AnnonceRecherche'=>$annonceRecherche]);
         $transactionValide = $transactionRepository->findBy(['statut'=>'Validé','AnnonceRecherche'=>$annonceRecherche]); 
        //   $statut = null;
        //   // dd($annonceRecherche);
        // if (null != $annonceRecherche->getTransaction()) {
        //         dd($annonceRecherche->getTransaction());
        //        $statut = $annonceRecherche->getTransaction()->getStatut();
        //    }

          // ;
           if  (null !=  $transactionValidation) {
            $this->addFlash("danger", "Le paiement a déja été éffectué") ;
              return $this->redirectToRoute('app_front');
           }
           if (null != $transactionValide) {
            $this->addFlash("danger", "La transaction a déja été validée") ;
              return $this->redirectToRoute('app_front');
           }
           
         return $this->render('front/demandePaiement.html.twig',[
            'annonceRecherche'=> $annonceRecherche,
            'stripe_key' => $_ENV["STRIPE_KEY"],
            'idPaiement' => $annonceRecherche->getId(),
            'idExpediteur' => $expediteur->getId(),
            

         ]);

    }

    // ---------------------------------- -Route pour la demamnde paiement  l'annonce Trouve
    
    #[Route('/paiementTrouve/{id}', name: 'app_paiementTrouve')]
   
    public function demandePaiementTrouve(AnnonceTrouve $annonceTrouve,TransactionRepository $transactionRepository): Response
    {
          if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

         $expediteur = $this->getUser(); 

         if (null == $expediteur->getTrouveurObjet()) {
          $this->addFlash("info", "Vous devez vous inscrire en tant que trouveur d'objet  !") ;
          return $this->redirectToRoute('app_trouveur_objet_nouveau');
         }

         $destinataire = $annonceTrouve->getTrouveurObjet()->getIdUser();
          // dd($destinataire);
         if ($expediteur == $destinataire) {
            $this->addFlash("danger", "Vous ne pouvez pas répondre à votre propre annonce  !") ;
            return $this->redirectToRoute('app_front');
         }

         $transactionValidation = $transactionRepository->findBy(['statut'=>'En attente de validation','AnnonceTrouve'=>$annonceTrouve]);
         $transactionValide = $transactionRepository->findBy(['statut'=>'Validé','AnnonceTrouve'=>$annonceTrouve]); 
        
           if  (null !=  $transactionValidation) {
            $this->addFlash("danger", "Le paiement a déja été éffectué") ;
              return $this->redirectToRoute('app_front');
           }
           if (null != $transactionValide) {
            $this->addFlash("danger", "La transaction a déja été validée") ;
              return $this->redirectToRoute('app_front');
           }

         $transaction = new Transaction();

          $transaction->setStatut('En attente de paiement')
                      ->setDateDeTransaction(new \DateTime())
                      ->setAnnonceTrouve($annonceTrouve)
                      ->setIdUser($expediteur)
                      ->setIdCreateur($destinataire->getId())
          ;

          $transactionRepository->save($transaction,true);
         
         

        //  $notifications =  $notificationRepository->findBy(['idUser'=>$user->getId()],['id' => 'DESC']);

        //   $notifications = $user->getNotifications()->getContenu();
          // dd($annonceRecherche);

        //   dd($expediteur);

         return $this->render('front/demandePaiementTrouve.html.twig',[
            'annonceTrouve'=> $annonceTrouve,
            'stripe_key' => $_ENV["STRIPE_KEY"],
            'idAnnonceTrouve' => $annonceTrouve->getId(),
            'idExpediteur' => $expediteur->getId(),
            

         ]);

    }

    // ------------------------- ---------------- ------Route apres le paiement éffectuer annonce Recherche

    #[Route('/afterPaiement/{idPaiement}/{idExpediteur}', name: 'afterPaiement')]
   
  
   public function afterPaiement($idPaiement , $idExpediteur, TransactionRepository $transactionRepository, NotificationRepository $notificationRepository, AnnonceRechercheRepository $annonceRechercheRepository): Response
   {
       if (!$this->getUser()) {
           return $this->redirectToRoute('app_login');
         }


          $transaction = $transactionRepository->findOneBy(['AnnonceRecherche'=>$idPaiement, 'idUser'=>$idExpediteur ]);
          $transaction->setStatut('En attente de validation')
          ;

          $transactionRepository->save($transaction,true);

          // ------------------   Création de la Notification vert le chercheur (lui meme)

          $notification = new Notification();
        

         $notification->setDateDenvoi(new \DateTime())
                      ->setContenu('Vous avez payé pour votre annonce numéro ' . $idPaiement ."\n" .'veuillez accéder a la page validation en cliquant ci-dessous' . ' (étape 2) ')
                      ->setIdUser($this->getUser())
                      ->setTypeNotif('information de paiement effectué')
                      ->setNumeroAnnonceRecherche($idPaiement)
                      ->setStatut(0)
                      ->setIdExpediteur($this->getUser()->getId())
                      ->setIdTransaction($transaction->getId())
                      ;
         
           $notificationRepository->save($notification,true);

           
           
           $annonceRecherche = $annonceRechercheRepository->findOneBy(['id'=>$idPaiement]);
           
           $expediteur = $this->getUser(); 
           
           $destinataire = $transaction->getIdUser();
           
           //----------  --------  Création de la notification vert le trouveur  
           
           $notification2= new Notification();
           
           
           $notification2->setDateDenvoi(new \DateTime())
           ->setContenu($expediteur->getPseudo(). "\n" .' a Payé pour votre annonce ' ."\n"  .$annonceRecherche->getTitre() . "\n" . " Numéro d'annonce ". $annonceRecherche->getId() ."\n"  .'veuillez vous mettre d\'accord pour la restitution en cliquant sur le lien ci-dessous' )
           ->setIdUser($destinataire)
           ->setIdExpediteur($expediteur->getId())
           ->setTypeNotif('information de  mise en relation')
           ->setNumeroAnnonceRecherche($annonceRecherche->getId())
           ->setStatut(0)
           ->setIdTransaction($transaction->getId())
           ;
           
           $notificationRepository->save($notification2,true);
       
         
           $notification3 = new Notification();
        

           $notification3->setDateDenvoi(new \DateTime())
           ->setContenu('Vous avez payé pour' ."\n"  .$annonceRecherche->getTitre() ."\n" . " Numéro d'annonce ". $annonceRecherche->getId() . "\n" .' veuillez vous mettre d\'accord pour la restitution en cliquant sur le lien ci-dessous' . ' (étape 1) ')
                        ->setIdUser($this->getUser())
                        ->setTypeNotif('information de  mise en relation')
                        ->setNumeroAnnonceRecherche($idPaiement)
                        ->setStatut(0)
                        ->setIdExpediteur($this->getUser()->getId())
                        ->setIdTransaction($transaction->getId())
                        ;
           
             $notificationRepository->save($notification3,true);

         return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);

   }
    
    //  ------------------------- ---------------- ------Route apres le paiement éffectuer annonce Trouve

     #[Route('/afterPaiementTrouve/{idAnnonceTrouve}/{idExpediteur}', name: 'afterPaiementTrouve')]
   
  
     public function afterPaiementTrouve($idAnnonceTrouve , $idExpediteur, TransactionRepository $transactionRepository, AnnonceTrouveRepository $annonceTrouveRepository, NotificationRepository $notificationRepository): Response
     {
         if (!$this->getUser()) {
             return $this->redirectToRoute('app_login');
           }
  
  
            $transaction = $transactionRepository->findOneBy(['AnnonceTrouve'=>$idAnnonceTrouve, 'idUser'=>$idExpediteur ]);
            $transaction->setStatut('En attente de validation')
            ;
  
            $transactionRepository->save($transaction,true);
  
            //  dd($transaction->getId());
  
  
          //  dd($idPaiement, $idExpediteur);
  
              $user = $this->getUser();
  
             
              
              $annonceTrouve =  $annonceTrouveRepository->find($idAnnonceTrouve);
   
              $destinataire = $annonceTrouve->getTrouveurObjet()->getIdUser();

              
         $notification = new Notification();
        

         $notification->setDateDenvoi(new \DateTime())
                      ->setContenu($this->getUser()->getPseudo() ."\n" .' a Payé pour votre annonce ' ."\n" .$annonceTrouve->getTitre() ."\n" . " Numéro d'annonce ". $annonceTrouve->getId() ."\n"  .'veuillez accéder a la page message  en cliquant ci-dessous pour vous mettre d\'accord' )
                      ->setIdUser($destinataire)
                      ->setIdExpediteur($user->getId())
                      ->setTypeNotif('information de  mise en relation')
                      ->setNumeroAnnonceTrouve($annonceTrouve->getId())
                      ->setStatut(0)
                      ->setIdTransaction($transaction->getId())
                      ;
         
           $notificationRepository->save($notification,true);

          //  création d'une  notification qui est envoyer a celluit qui créer la transaction  
          $notification2 = new Notification();
        

          $notification2->setDateDenvoi(new \DateTime())
                       ->setContenu('Vous avez payé  pour votre annonce ' ."\n" .$annonceTrouve->getTitre() ."\n" ."\n" . " Numéro d'annonce ". $annonceTrouve->getId() . "\n" . 'veuillez accéder a la page validation en cliquant ci-dessous' . ' (étape 2) ')
                       ->setIdUser($this->getUser())
                       ->setTypeNotif('information de paiement effectué')
                       ->setNumeroAnnonceTrouve($idAnnonceTrouve)
                       ->setStatut(0)
                       ->setIdExpediteur($this->getUser()->getId())
                       ->setIdTransaction($transaction->getId())
                       ;
          
            $notificationRepository->save($notification2,true);
              

          //  création d'une  notification qui est envoyer a celluit qui créer la transaction  
          $notification3 = new Notification();
        

          $notification3->setDateDenvoi(new \DateTime())
                       ->setContenu($annonceTrouve->getTitre() ."\n" .'veuillez vous mettre d\'accord pour la restitution en accédant au lien ci-dessous'. ' (étape 1) ')
                       ->setIdUser($this->getUser())
                       ->setTypeNotif('information de  mise en relation')
                       ->setNumeroAnnonceTrouve($idAnnonceTrouve)
                       ->setStatut(0)
                       ->setIdExpediteur($this->getUser()->getId())
                       ->setIdTransaction($transaction->getId())
                       ;
          
            $notificationRepository->save($notification3,true);
              

           return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
  
     }
      
    //  ------------------  --------- Route pour les litige 
   
     #[Route('/transaction/litige', name: 'app_litige', methods: ['POST'])]
     public function litige( Request $request,TransactionRepository $transactionRepository,LitigeRepository $litigeRepository): Response
     {

      if (!$this->getUser()) {
        return $this->redirectToRoute('app_login');
      }
      
  
      $idTransaction = $request->request->getInt('idTransactionLitigeDebut');
      // dd($idTransaction);
      $userId =  $this->getUser()->getId(); 
      $userNom = $this->getUser()->getNom(); 
      $userPrenom = $this->getUser()->getPrenom(); 
      $userEmail = $this->getUser()->getEmail(); 
       
   


      $litige = $litigeRepository->findOneBy(['idUser'=>$this->getUser()->getId(),'idTransaction'=>$idTransaction]);

    

            $transaction =  $transactionRepository->find(intval($idTransaction));
            // dd($transaction);

        // Obtenir la date d'il y a 5 jours
        $delaiAttente = new \DateTime('-5 days');
       

       if (null != $litige) {
        
        // if ($litige->getIdTransaction() == $transaction->getId()) {  
          
          $this->addFlash("warning", "Nous avons déjà un litige en cours pour cette transaction. Nous vous remercions de patienter et nous vous contacterons prochainement pour résoudre cette situation.") ;
          return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
          
        // }
      }
        
        $litige = new Litige();
        
        $form = $this->createForm(LitigeType::class, $litige);
        $form->handleRequest($request);

        // dd($transaction->getId());

        if ($form->isSubmitted() && $form->isValid()) {
          $idTransaction = $request->request->get('idTransactionLitige');
        //  dd($idTransaction);
          $litige->setDateLitige(new \DateTime());
          $litige->setIdTransaction(intval($idTransaction));
          $litige->setIduser($userId);
          $litige->setNom($userNom);
          $litige->setPrenom($userPrenom);
          $litige->setEmail($userEmail);
          
          $litigeRepository->save($litige, true);
          
          $this->addFlash("success", "Votre litige a bien été enregistré !");
         
          return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
        }

        
      
           if ($transaction->getDateDeTransaction() < $delaiAttente) {  
             return $this->renderform("front/litige.html.twig", [
               'formlitige' => $form,
               'transaction' => $transaction

             ]);
           }else {
             $this->addFlash("warning", "merci d'attendre une durée minimale de 5 jours avant de contester.") ;
      
                  return $this->redirectToRoute('app_front', [], Response::HTTP_SEE_OTHER);
           }
     
          }


    

   
    }
