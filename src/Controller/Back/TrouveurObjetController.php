<?php

namespace App\Controller\Back;

use App\Entity\TrouveurObjet;
use App\Form\TrouveurObjetType;
use App\Repository\TrouveurObjetRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/trouveur/objet')]
class TrouveurObjetController extends AbstractController
{
    #[Route('/', name: 'app_trouveur_objet_index', methods: ['GET', 'POST'])]
    public function index(TrouveurObjetRepository $trouveurObjetRepository,PaginatorInterface $paginator, Request $request): Response
    {

        $trouveurObjet = $trouveurObjetRepository->findAll();
    
        $queryBuilder = $trouveurObjetRepository->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC');
    
        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );
    
        if ($request->isMethod('POST')) {
            $trouveurObjetId = $request->request->get('trouveurObjet_id');
            if ($trouveurObjetId !== null) {
                $trouveurObjet = $trouveurObjetRepository->find($trouveurObjetId);
                if ($trouveurObjet === null) {
                    $this->addFlash('danger', 'Le trouveurObjet avec cet ID n\'existe pas.');
                } else {
                    return $this->render('back/trouveur_objet/show.html.twig', [
                        'trouveur_objet' => $trouveurObjet,
                    ]);
                }
            }
        }



        return $this->render('back/trouveur_objet/index.html.twig', [
            'trouveur_objets' => $trouveurObjet,
            'pagination' => $pagination
        ]);
    }

    

    #[Route('/{id}', name: 'app_trouveur_objet_show', methods: ['GET'])]
    public function show(TrouveurObjet $trouveurObjet): Response
    {
        return $this->render('back/trouveur_objet/show.html.twig', [
            'trouveur_objet' => $trouveurObjet,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_trouveur_objet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, TrouveurObjet $trouveurObjet, TrouveurObjetRepository $trouveurObjetRepository,CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $form = $this->createForm(TrouveurObjetType::class, $trouveurObjet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $trouveurObjetRepository->save($trouveurObjet, true);

            return $this->redirectToRoute('app_trouveur_objet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/trouveur_objet/edit.html.twig', [
            'trouveur_objet' => $trouveurObjet,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue(),
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_trouveur_objet_delete', methods: ['POST'])]
    public function delete(Request $request, TrouveurObjet $trouveurObjet, TrouveurObjetRepository $trouveurObjetRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$trouveurObjet->getId(), $request->request->get('_token'))) {
            $trouveurObjetRepository->remove($trouveurObjet, true);
        }

        return $this->redirectToRoute('app_trouveur_objet_index', [], Response::HTTP_SEE_OTHER);
    }
}
