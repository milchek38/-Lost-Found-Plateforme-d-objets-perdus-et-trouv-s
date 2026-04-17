<?php

namespace App\Controller\Back;

use App\Entity\Notification;
use App\Form\NotificationType;
use App\Repository\NotificationRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/notification/back')]
class NotificationBackController extends AbstractController
{
    #[Route('/', name: 'app_notification_back_index', methods: ['GET', 'POST'])]
    public function index(NotificationRepository $notificationRepository,PaginatorInterface $paginator,Request $request): Response
{

    $queryBuilder = $notificationRepository->createQueryBuilder('a')
        ->orderBy('a.id', 'DESC');

    if ($request->isMethod('POST')) {
        $notificationId = $request->request->get('notification_id');
        if ($notificationId !== null) {
            $notification =  $notificationRepository->find($notificationId);
            if ($notification === null) {
                $this->addFlash('danger', 'La notification avec cet ID n\'existe pas.');
            } else {
                return $this->render('back/notification_back/show.html.twig', [
                    'notification' => $notification,
                ]);
            }
           
        }
    }

    $pagination = $paginator->paginate(
        $queryBuilder, /* QueryBuilder */
        $request->query->getInt('page', 1), /*page number*/
        18/*limit per page*/
    );

    $notifications = $pagination->getItems();

    return $this->render('back/notification_back/index.html.twig', [
        'notifications' => $notifications,
        'pagination' => $pagination
    ]);
}

    #[Route('/new', name: 'app_notification_back_new', methods: ['GET', 'POST'])]
    public function new(Request $request, NotificationRepository $notificationRepository): Response
    {
        $notification = new Notification();
        $form = $this->createForm(NotificationType::class, $notification);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $notification->setIdExpediteur($this->getUser()->getId());
            $notification->setStatut(0);
            $notification->setDateDenvoi(new \DateTime());
            $notificationRepository->save($notification, true);

            return $this->redirectToRoute('app_notification_back_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/notification_back/new.html.twig', [
            'notification' => $notification,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_notification_back_show', methods: ['GET'])]
    public function show(Notification $notification): Response
    {
        return $this->render('back/notification_back/show.html.twig', [
            'notification' => $notification,
        ]);
    }

   

    #[Route('/{id}', name: 'app_notification_back_delete', methods: ['POST'])]
    public function delete(Request $request, Notification $notification, NotificationRepository $notificationRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$notification->getId(), $request->request->get('_token'))) {
            $notificationRepository->remove($notification, true);
        }

        return $this->redirectToRoute('app_notification_back_index', [], Response::HTTP_SEE_OTHER);
    }
}
