<?php

namespace App\Controller\Back;

use App\Entity\Litige;
use App\Repository\LitigeRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/litige')]
class LitigeController extends AbstractController
{
    #[Route('/', name: 'app_litige_index', methods: ['GET'])]
    public function index(LitigeRepository $litigeRepository,PaginatorInterface $paginator, Request $request): Response
    {

        $queryBuilder = $litigeRepository->createQueryBuilder('t')
        ->orderBy('t.id', 'DESC');

        $pagination = $paginator->paginate(
        $queryBuilder, /* QueryBuilder */
        $request->query->getInt('page', 1), /*page number*/
        18/*limit per page*/
    );
       

        return $this->render('back/litige/index.html.twig', [
            'litiges' => $litigeRepository->findAll(),
            'pagination' => $pagination
        ]);
    }



    #[Route('/{id}', name: 'app_litige_show', methods: ['GET'])]
    public function show(Litige $litige): Response
    {


        return $this->render('back/litige/show.html.twig', [
            'litige' => $litige,
        ]);
    }



    #[Route('/{id}', name: 'app_litige_delete', methods: ['POST'])]
    public function delete(Request $request, Litige $litige, LitigeRepository $litigeRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$litige->getId(), $request->request->get('_token'))) {
            $litigeRepository->remove($litige, true);
        }

        return $this->redirectToRoute('app_litige_index', [], Response::HTTP_SEE_OTHER);
    }
}
