<?php

namespace App\Controller\Back;

use App\Entity\DemandeurObjet;
use App\Form\DemandeurObjetType;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\DemandeurObjetRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/demandeur/objet')]
class DemandeurObjetController extends AbstractController
{
    #[Route('/', name: 'app_demandeur_objet_index', methods: ['GET', 'POST'])]
    public function index(DemandeurObjetRepository $demandeurObjetRepository, PaginatorInterface $paginator, Request $request): Response
    {

        $demandeurObjet = $demandeurObjetRepository->findAll();
    
        $queryBuilder = $demandeurObjetRepository->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC');
    
        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );
    
        if ($request->isMethod('POST')) {
            $demandeurObjetId = $request->request->get('demandeurObjet_id');
            if ($demandeurObjetId !== null) {
                $demandeurObjet = $demandeurObjetRepository->find($demandeurObjetId);
                if ($demandeurObjet === null) {
                    $this->addFlash('danger', 'Le demandeurObjet avec cet ID n\'existe pas.');
                } else {
                    return $this->render('back/demandeur_objet/show.html.twig', [
                        'demandeur_objet' => $demandeurObjet,
                    ]);
                }
            }
        }


        return $this->render('back/demandeur_objet/index.html.twig', [
            'demandeur_objets' => $demandeurObjet,
            'pagination' => $pagination
        ]);
    }

  

    #[Route('/{id}', name: 'app_demandeur_objet_show', methods: ['GET'])]
    public function show(DemandeurObjet $demandeurObjet): Response
    {
        return $this->render('back/demandeur_objet/show.html.twig', [
            'demandeur_objet' => $demandeurObjet,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_demandeur_objet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, DemandeurObjet $demandeurObjet, DemandeurObjetRepository $demandeurObjetRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $form = $this->createForm(DemandeurObjetType::class, $demandeurObjet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $demandeurObjetRepository->save($demandeurObjet, true);

            return $this->redirectToRoute('app_demandeur_objet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/demandeur_objet/edit.html.twig', [
            'demandeur_objet' => $demandeurObjet,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
    }

    #[Route('/{id}', name: 'app_demandeur_objet_delete', methods: ['POST'])]
    public function delete(Request $request, DemandeurObjet $demandeurObjet, DemandeurObjetRepository $demandeurObjetRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$demandeurObjet->getId(), $request->request->get('_token'))) {
            $demandeurObjetRepository->remove($demandeurObjet, true);
        }

        return $this->redirectToRoute('app_demandeur_objet_index', [], Response::HTTP_SEE_OTHER);
    }
}
