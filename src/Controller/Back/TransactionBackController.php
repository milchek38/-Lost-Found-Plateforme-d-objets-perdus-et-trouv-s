<?php

namespace App\Controller\Back;

use App\Entity\Transaction;
use App\Repository\TransactionRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/transaction/back')]
class TransactionBackController extends AbstractController
{
    #[Route('/', name: 'app_transaction_back_index', methods: ['GET', 'POST'])]
    public function index(TransactionRepository $transactionRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $transactions = $transactionRepository->findAll();
    
        $queryBuilder = $transactionRepository->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC');
    
        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );
    
        if ($request->isMethod('POST')) {
            $transactionId = $request->request->get('transaction_id');
            if ($transactionId !== null) {
                $transaction = $transactionRepository->find($transactionId);
                if ($transaction === null) {
                    $this->addFlash('danger', 'La Transaction avec cet ID n\'existe pas.');
                } else {
                    return $this->render('back/transaction_back/show.html.twig', [
                        'transaction' => $transaction,
                    ]);
                }
            }
        }
    
        return $this->render('back/transaction_back/index.html.twig', [
            'transactions' => $transactions,
            'pagination' => $pagination
        ]);
    }




//     ---------------------- Route pour voir le totale des transaction part jour par mois par semaine 

    #[Route('/totaletransaction', name: 'app_transaction_back_totaletransation', methods: ['GET'])]
    public function indextotale(TransactionRepository $transactionRepository,): Response
    {

        


        return $this->render('back/transaction_back/totaleTransaction.html.twig', [
            'transactions' => $transactionRepository->findAll(),
            
        ]);
    }

 

    #[Route('/{id}', name: 'app_transaction_back_show', methods: ['GET'])]
    public function show(Transaction $transaction): Response
    {
    
       

        return $this->render('back/transaction_back/show.html.twig', [
            'transaction' => $transaction,
        ]);
    }

    //  ----------------------Route pour voir les transaction archiver  le show 

    #[Route('/archive/{id}', name: 'app_transaction_back_Archive', methods: ['GET'])]
    public function archive(Transaction $transaction,TransactionRepository $transactionRepository): Response
    {
    
       
         $transaction->setStatut('Archivé');

         $transactionRepository->save($transaction,true);  



         return $this->redirectToRoute('app_transaction_back_index', [], Response::HTTP_SEE_OTHER);
    }

    // --------------------  ------ route transaction archivées  index
    #[Route('/transaction/archive', name: 'app_transaction_archives', methods: ['GET', 'POST'])]
    public function archivevue(TransactionRepository $transactionRepository, PaginatorInterface $paginator,Request $request): Response
    {

        $transactions = $transactionRepository->findby(['statut' => 'Archivé'],['id' => 'DESC']);


        
        $queryBuilder = $transactionRepository->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC');
    
        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );

        
        if ($request->isMethod('POST')) {
            $transactionArchiveId = $request->request->get('transactionArchive_id');
            if ($transactionArchiveId !== null) {
                $transaction = $transactionRepository->findOneby(['statut' => 'Archivé','id' => $transactionArchiveId]);
                // dd($transaction);
                if ($transaction === null) {
                    $this->addFlash('danger', 'La Transaction Archivée avec cet ID n\'existe pas.');
                } else {
                    return $this->render('back/transaction_back/showArchive.html.twig', [
                        'transaction' => $transaction,
                    ]);
                }
            }
        }





        return $this->render('back/transaction_back/archive.html.twig', [
            'transactions' => $transactions, 
            'pagination' => $pagination
        ]);
    }

    //---------------   route pour voir les archive 
    
    #[Route('/archive/transaction/{id}', name: 'app_transaction_back_show_archive', methods: ['GET'])]
    public function showArchive(Transaction $transaction): Response
    {
    
       

        return $this->render('back/transaction_back/showArchive.html.twig', [
            'transaction' => $transaction,
        ]);
    }
   

    #[Route('/{id}', name: 'app_transaction_back_delete', methods: ['POST'])]
    public function delete(Request $request, Transaction $transaction, TransactionRepository $transactionRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$transaction->getId(), $request->request->get('_token'))) {
            $transactionRepository->remove($transaction, true);
        }

        return $this->redirectToRoute('app_transaction_back_index', [], Response::HTTP_SEE_OTHER);
    }
}
