<?php

namespace App\Controller\Back;

use App\Entity\Message;
use App\Repository\MessageRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/message/back')]
class MessageBackController extends AbstractController
{
    #[Route('/', name: 'app_message_back_index', methods: ['GET'])]
    public function index(MessageRepository $messageRepository,PaginatorInterface $paginator, Request $request): Response
    {

        
        $queryBuilder = $messageRepository->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC');
    
        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );


        return $this->render('back/message_back/index.html.twig', [
            'messages' => $messageRepository->findAll(),
            'pagination' => $pagination
        ]);
    }

  
    #[Route('/{id}', name: 'app_message_back_show', methods: ['GET'])]
    public function show(Message $message): Response
    {
        return $this->render('back/message_back/show.html.twig', [
            'message' => $message,
        ]);
    }


    #[Route('/{id}', name: 'app_message_back_delete', methods: ['POST'])]
    public function delete(Request $request, Message $message, MessageRepository $messageRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$message->getId(), $request->request->get('_token'))) {
            $messageRepository->remove($message, true);
        }

        return $this->redirectToRoute('app_message_back_index', [], Response::HTTP_SEE_OTHER);
    }
}
