<?php

namespace App\Controller;

use App\Entity\Message;
use App\Entity\Notification;
use App\Form\MessageType;
use App\Entity\Transaction;
use App\Repository\MessageRepository;
use App\Repository\NotificationRepository;
use App\Repository\TransactionRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;

class MessageController extends AbstractController
{

  // ------------------ ------------------------  Route Acueille des Méssage
    #[Route('/message/{idTransaction}/{idNotif}', name: 'app_message')]
    /**
      *  @ParamConverter("notification", class="App\Entity\Notification", options={"id" = "idNotif"})
      *
      * @ParamConverter("transaction", class="App\Entity\Transaction", options={"id" = "idTransaction"})
      */
    public function index(Transaction $transaction ,Notification $notification, MessageRepository $messageRepository): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

            // $expediteur = $notification->getIdUser();

            // $destinataire = $notification->getIdExpediteur();

      // début insertion dune copie 
        // Vérifier si l'utilisateur connecté est le créateur de la transaction
          // $dump = $transaction->getIdCreateur().' '. $transaction->getIdUser()->getId().' '. $this->getUser()->getId();

          if ($transaction->getIdCreateur()  != $this->getUser()->getId() && $transaction->getIdUser()->getId() != $this->getUser()->getId())  {
               $this->addFlash("danger", "Vous n'avez pas le droit d'accéder à cette page");
               return $this->redirectToRoute('app_front');
             }
             

           

             $messages = $messageRepository->findBy(['idDestinataire'=>$this->getUser()],['id' => 'DESC']);
             
             

      
      // fint insertion     

        return $this->render('message/index.html.twig', [
          'transaction' => $transaction,
          'notification'=> $notification,
          'messages' => $messages
            
        ]);
    }

    // --------------------------    ------------------------   route création du méssage 
   
    #[Route('/send/{idTransaction}/{idNotif}', name: 'send')]
      /**
      *  @ParamConverter("notification", class="App\Entity\Notification", options={"id" = "idNotif"})
      *
      * @ParamConverter("transaction", class="App\Entity\Transaction", options={"id" = "idTransaction"})
      */
    public function send (Transaction $transaction , Notification $notification, Request $request, EntityManagerInterface $manager, UserRepository $userRepository): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }
           
          
          if ($transaction->getIdCreateur()  != $this->getUser()->getId() && $transaction->getIdUser()->getId() != $this->getUser()->getId())  {
            $this->addFlash("danger", "Vous n'avez pas le droit d'accéder à cette page");
            return $this->redirectToRoute('app_front');
          }
          
          $expediteur = $notification->getIdUser();
        // dd($expediteur->getId());
          $transactionIdUser = $transaction->getIdUser()->getId();

          //  dd($transaction->getId());
          
          // $expediteur = $this->getUser(); 
          // dd($this->getUser()->getId() );
          // dd($transactionIdUser);
          if ($transactionIdUser == $this->getUser()->getId()) {
            //  dd($transactionIdUser);
            $destinataireId = $transaction->getIdCreateur();
     
          } else {
            $destinataireId = $transactionIdUser;
            

            
          }
          // $expediteur = $this->getUser();

          $destinataire = $userRepository->find($destinataireId);
     
          // if ($expediteur == $idDestinataire ) {
          //   # code...
          // }
    
          $message = new Message();
          $form = $this->createForm(MessageType::class, $message);
 
          // permet de recupperer le formulaire dans la roquerte et de le traiter 
          $form->handleRequest($request);

          if($form->isSubmitted() && $form->isValid()) {
            $message->setidExpediteur($expediteur)
                    ->setMessageDate(new \DateTime())
                    ->setIdDestinataire($destinataire)
                    ->setTransaction($transaction)
                    ->setStatut(0)
            ;
         
            $manager->persist($message);
            $manager->flush();
          

             $this->addFlash("success", "Message envoyé avec succès.");
             return $this->redirectToRoute("app_front");
          }
        return $this->render('message/send.html.twig', [
           "form" => $form->createView(),
           "transaction" => $transaction,
           "notification" => $notification,
        ]);
    }

        // ------------------------   -------------------Route pour les message envoyer

        #[Route('/envoye/{idTransaction}/{idNotif}', name: 'envoye')]
            /**
      *  @ParamConverter("notification", class="App\Entity\Notification", options={"id" = "idNotif"})
      *
      * @ParamConverter("transaction", class="App\Entity\Transaction", options={"id" = "idTransaction"})
      */
         public function envoye (Transaction $transaction, Notification $notification): Response
         {

         if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
           }
       
          if ($transaction->getIdCreateur()  != $this->getUser()->getId() && $transaction->getIdUser()->getId() != $this->getUser()->getId())  {
            $this->addFlash("danger", "Vous n'avez pas le droit d'accéder à cette page");
            return $this->redirectToRoute('app_front');
          }
       
          
        return $this->render('message/envoye.html.twig',[
          "transaction" => $transaction,
          "notification" => $notification,
        ]);
      }

      // ----------------------- ------------------------------- Route pour les message recu 

      #[Route('/reception/{idTransaction}/{idNotif}', name: 'reception')]
      /**
*  @ParamConverter("notification", class="App\Entity\Notification", options={"id" = "idNotif"})
*
* @ParamConverter("transaction", class="App\Entity\Transaction", options={"id" = "idTransaction"})
*/
   public function reception (Transaction $transaction, Notification $notification, MessageRepository $messageRepository): Response
   {
     if (!$this->getUser()) {
      return $this->redirectToRoute('app_login');
      }
     
    if ($transaction->getIdCreateur()  != $this->getUser()->getId() && $transaction->getIdUser()->getId() != $this->getUser()->getId())  {
      $this->addFlash("danger", "Vous n'avez pas le droit d'accéder à cette page");
      return $this->redirectToRoute('app_front');
    }

    $transactionIdUser = $transaction->getIdUser()->getId();

   if (null != $transaction->getAnnonceRecherche()) {
      if ($transactionIdUser == $this->getUser()->getId()) {
            
      $destinataireId = $transaction->getIdCreateur();
      // dd($destinataireId);
      
    } else {
      $destinataireId = $transactionIdUser;
      // dd($destinataireId);
      
     }
   }else {
       if ($transactionIdUser == $this->getUser()->getId()) {
      //  dd($transactionIdUser);
       $destinataireId = $transaction->getIdCreateur();

       
      } else {
        $destinataireId = $notification->getIdExpediteur();
      
      
    }
   }  
  

    $messages = $messageRepository->findBy(['idDestinataire'=>$this->getUser()],['id' => 'DESC']);

    foreach ($messages as $message ) {
      $message ->setStatut(1)
      ;
      $messageRepository->save($message,true);
    }
    
  return $this->render('message/reception.html.twig',[
    "transaction" => $transaction,
    "notification" => $notification,
    "messages" => $messages
  ]);
}



// -------------           ---------------  -----------------------Rajout de milchek





// ------------------ ------------------------  Route Acueille des Méssage
#[Route('/message/profil', name: 'app_messageProfil')]

public function indexMessageProfil( TransactionRepository $transactionRepository): Response
{
    if (!$this->getUser()) {
        return $this->redirectToRoute('app_login');
      }

     
      $transactionAttenteUserTrouve = $transactionRepository->findBy([ 'idUser'=>$this->getUser(),'statut'=>'En attente de validation' ]);
    
      

      $transactionAttenteCreateurRecherche = $transactionRepository->findBy([ 'idCreateur'=>$this->getUser(),'statut'=>'En attente de validation' ]);

       
        // dd($transactionAttenteCreateurRecherche);

    //  dd($transactionAttenteUser);
    //  if pour limiter le user ah rentrer dans message seulement si il la une transaction en attente de validation
      if (empty($transactionAttenteUserTrouve) && (empty($transactionAttenteCreateurRecherche)) ) {
        $this->addFlash("danger", "Vous n'avez pas de transactions en attente de validation.");
        return $this->redirectToRoute('app_front');
    }


     
    

  // début insertion dune copie 
    // Vérifier si l'utilisateur connecté est le créateur de la transaction
      // $dump = $transaction->getIdCreateur().' '. $transaction->getIdUser()->getId().' '. $this->getUser()->getId();

     
      // foreach ($transactionAttente as $transaction) {
      //   if ($transaction->getIdCreateur() != $this->getUser()->getId() && $transaction->getIdUser()->getId() != $this->getUser()->getId()) {
      //       $this->addFlash("danger", "Vous n'avez pas le droit d'accéder à cette page");
      //       return $this->redirectToRoute('app_front');
      //    }
      // }

     
      // $annonceTrouve = [] ;
      // $annonceRecherche = [] ;



      
      //   foreach ($transactionAttenteUserTrouve as $transaction) {
      //     if ($transaction->getAnnonceTrouve() !== null) {
      //         $annonceTrouve[] =  $transaction->getAnnonceTrouve();
      //         // dd($transaction->getAnnonceTrouve());
      //     }
      //   } 
  
      //   foreach ($transactionAttenteCreateurRecherche as $transaction) {
      //     if ($transaction->getAnnonceRecherche() !== null) {
      //        $annonceRecherche[] =  $transaction->getAnnonceRecherche();
      //     }
      //   }


      $annonceTrouve = [];
      $annonceRecherche = [];
      
      foreach ($transactionAttenteUserTrouve as $transaction) {
          if ($transaction->getAnnonceTrouve() !== null) {
              $annonceTrouve[$transaction->getId()] = $transaction->getAnnonceTrouve();
          }
        }
        // dd($annonceTrouve);
      
      foreach ($transactionAttenteCreateurRecherche as $transaction) {
          if ($transaction->getAnnonceRecherche() !== null) {
              $annonceRecherche[$transaction->getId()] = $transaction->getAnnonceRecherche();
          }
          
      }

      

      
      
      if ($transactionAttenteUserTrouve = $transactionRepository->findBy([ 'idUser'=>$this->getUser(),'statut'=>'En attente de validation'  ])){
        
      foreach ($transactionAttenteUserTrouve as $transaction) {
        if ($transaction->getAnnonceRecherche() !== null) {
            $annonceTrouve[$transaction->getId()] =  $transaction->getAnnonceRecherche();
            // dd($transaction->getAnnonceTrouve());
        }
      } 

      foreach ($transactionAttenteCreateurRecherche as $transaction) {
        if ($transaction->getAnnonceTrouve() !== null) {
           $annonceRecherche[$transaction->getId()] =  $transaction->getAnnonceTrouve();
        }
      }
         
      }

      
      //  dd($annonceTrouve);

      //  dd($annonceRecherche);
         
        

    return $this->render('message_Profil/index.html.twig', [
     'annonceTrouve' => $annonceTrouve,
     'annonceRecherche' => $annonceRecherche
    ]);

  
}


// -----------       ------- Route intermédiere  pour aller  dans  mésssage  avec l'id noti et id transaction


    #[Route('/interMessage/{idTransaction}', name: 'app_interMessage')]
        /**
  *
  * @ParamConverter("transaction", class="App\Entity\Transaction", options={"id" = "idTransaction"})
  */
     public function InterMessage (Transaction $transaction,NotificationRepository $notificationRepository,): Response
     {

    if (!$this->getUser()) {
        return $this->redirectToRoute('app_login');
      }

      // dd($transaction->getId());
      // dd($idAnnonce);

      $notification = $notificationRepository->findOneBy([ 'idTransaction'=>$transaction->getId(),'typeNotif'=>'information de  mise en relation','idUser' =>$this->getUser() ]);

      // dd($notification);

      
   
      
    return $this->redirectToRoute('app_message',[
      'idNotif' => $notification->getId(),
      'idTransaction' => $transaction->getId(),
    ]);
  }
  
}