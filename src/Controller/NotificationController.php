<?php

namespace App\Controller;

use App\Entity\Transaction;
use App\Entity\Notification;
use App\Entity\AnnonceRecherche;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\NotificationRepository;
use App\Repository\TransactionRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;

class NotificationController extends AbstractController
{
    #[IsGranted("ROLE_USER")]
    #[Route('/notification/{id}', name: 'app_notification')]
    #[ParamConverter('post', options: ['mapping' => ['postSlug' => 'slug']])]
    public function index(AnnonceRecherche $annonceRecherche,NotificationRepository $notificationRepository,TransactionRepository $transactionRepository): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

         $expediteur = $this->getUser(); 

         $destinataire = $annonceRecherche->getDemandeurObjet()->getIdUser();

         if ($expediteur == $destinataire) {
            $this->addFlash("danger", "Vous ne pouvez pas répondre à votre propre annonce  !") ;
            return $this->redirectToRoute('app_front');
         }

         if (null == $expediteur->getTrouveurObjet()) {
          $this->addFlash("info", "Vous devez vous inscrire en tant que trouveur d'objet  !") ;
          return $this->redirectToRoute('app_trouveur_objet_nouveau');
          
         }

         // -------------  Créeation de la Transaction
     
         $transaction = new Transaction();
 
          $transaction->setStatut('En attente de paiement')
                      ->setDateDeTransaction(new \DateTime())
                      ->setAnnonceRecherche($annonceRecherche)
                      ->setIdUser($expediteur)
                      ->setIdCreateur($destinataire->getId())
          ;

          $transactionRepository->save($transaction,true);

        //  ----------------   Créeation de la notife

         $notification = new Notification();
        

         $notification->setDateDenvoi(new \DateTime())
                      ->setContenu($expediteur->getPseudo()."\n" ." a Répondu à votre recherche". "\n" . $annonceRecherche->getTitre(). "\n" . " Numéro d'annonce ". $annonceRecherche->getId() )
                      ->setIdUser($destinataire)
                      ->setIdExpediteur($expediteur->getId())
                      ->setTypeNotif('demande de paiement')
                      ->setNumeroAnnonceRecherche($annonceRecherche->getId())
                      ->setStatut(0)
                      ->setIdTransaction($transaction->getId())
                      ;
         
           $notificationRepository->save($notification,true);
        //  $destinataire->addNotification($notification);
        // $articleRepository->add($article);

         
         $this->addFlash("success", "Le Chercheur a bien été notifié que vous avez trouvé !") ;

         return $this->redirectToRoute('app_front');
    }

    #[Route('/notification/', name: 'app_notificationRecept')]
    public function notificationreception(NotificationRepository $notificationRepository, EntityManagerInterface $manager): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
          }

          $user = $this->getUser();

         $notifications =  $notificationRepository->findBy(['idUser'=>$user->getId()],['id' => 'DESC']);

         foreach($notifications as $notification) {
          $notification->setStatut(1);
          $manager->persist($notification);
        };
        $manager->flush();

        //   $notifications = $user->getNotifications()->getContenu();
          //  dd($notifications);

         return $this->render('front/notification.html.twig',[
            'notifications'=> $notifications,
         ]);



    }

}
 