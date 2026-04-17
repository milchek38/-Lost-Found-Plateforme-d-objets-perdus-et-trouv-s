<?php
 
namespace App\Controller;
 
use Stripe;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;



class StripeController extends AbstractController
{
    #[Route('/stripe', name: 'app_stripe')]
    public function index(): Response
    {
        dd($_ENV["STRIPE_KEY"]);

        return $this->render('front/demandePaiement.html.twig', [
            'stripe_key' => $_ENV["STRIPE_KEY"],
        ]);

        
    }
 
    

    // ----------  Route  stripe avec si il ya une eurreur l'annonce recherche 
    #[Route('/stripe/create-charge', name: 'app_stripe_charge', methods: ['POST'])]
    public function createCharge(Request $request)
    {
        if ($this->getUser()) {
            $user = $this->getUser();
        }
        
        Stripe\Stripe::setApiKey($_ENV["STRIPE_SECRET"]);
        Stripe\Stripe::setApiVersion('2022-11-15');
    
        try {
            Stripe\Charge::create([
                "amount" => ($request->request->get('prix')) * 100,
                "currency" => "eur",
                "source" => $request->request->get('stripeToken'),
                "description" => "Paiement de l'annonce Recherche ".$user->getPrenom()." ".$user->getNom(),
                "receipt_email" => $user->getEmail(), // définit l'email du client
                // 'mode' => 'payment',

                
            ]);

            // Envoi de l'email de confirmation de paiement
        //     $email = (new Email())
        //    ->from('sender@example.com')
        //    ->to($user->getEmail())
        //    ->subject('Confirmation de paiement')
        //    ->html('<p>Votre paiement a été effectué avec succès. Merci!</p>');
        //     $mailer->send($email);
            
        } catch (Stripe\Exception\CardException $e) {
            // En cas d'erreur de carte, capturez l'exception et affichez le message d'erreur
            if ($e->getMessage() == 'Your card has insufficient funds.') {
                $this->addFlash('danger', 'Votre compte ne dispose pas des fonds nécessaires ');
            }elseif ($e->getMessage() == 'Your card has expired.') {
                $this->addFlash('danger', 'Votre carte a expiré');
            }else {
                $this->addFlash('danger', 'Une erreur est intervenue veuillez contacter votre banque');        
            }
            return $this->redirectToRoute('app_front');
        }
    
        $this->addFlash(
            'success',
            'Paiement réussi'
        );
        return $this->redirectToRoute('afterPaiement', [
            'idPaiement' => $request->request->get('idPaiement'),
            'idExpediteur' => $request->request->get('idExpediteur'),
        ], Response::HTTP_SEE_OTHER);
    }
 

    //  ---------------- -----------------    Route stripe pour l'annonce Trouve

    #[Route('/stripe/create-charge-trouve', name: 'app_stripe_charge_trouve', methods: ['POST'])]
    public function createChargeTrouve(Request $request)
    {
        if ($this->getUser()) {
            $user = $this->getUser();
        }
            

        Stripe\Stripe::setApiKey($_ENV["STRIPE_SECRET"]);

        try {
            Stripe\Charge::create ([
                   "amount" => ($request->request->get('prix')) * 100  ,
                   "currency" => "eur",
                   "source" => $request->request->get('stripeToken'),
                   "description" => "Paiement de l'annonce Trouve ".$user->getPrenom()." ".$user->getNom(),
                   "receipt_email" => $user->getEmail(), // définit l'email du client
                  

                   
           ]);

             // Envoi de l'email de confirmation de paiement
            //  $email = (new Email())
            //  ->from('sender@example.com')
            //  ->to($user->getEmail())
            //  ->subject('Confirmation de paiement')
            //  ->html('<p>Votre paiement a été effectué avec succès. Merci!</p>');
            //   $mailer->send($email);

        } catch (Stripe\Exception\CardException $e) {
            // En cas d'erreur de carte, capturez l'exception et affichez le message d'erreur
            if ($e->getMessage() == 'Your card has insufficient funds.') {
                $this->addFlash('danger', 'Votre compte ne dispose pas des fonds nécessaires ');
            }elseif ($e->getMessage() == 'Your card has expired.') {
                $this->addFlash('danger', 'Votre carte a expiré');
            }else {
                $this->addFlash('danger', 'Une erreur est intervenue veuillez contacter votre banque');        
            }
            return $this->redirectToRoute('app_front');
        }
        $this->addFlash(
            'success',
            'Paiement Reussi'
        );
        return $this->redirectToRoute('afterPaiementTrouve', [
            'idAnnonceTrouve'=>$request->request->get('idAnnonceTrouve'),
            'idExpediteur'=>$request->request->get('idExpediteur'),
        ], Response::HTTP_SEE_OTHER);
    }

   
}