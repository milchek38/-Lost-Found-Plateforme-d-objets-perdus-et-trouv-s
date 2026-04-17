<?php

namespace App\Controller\Back;


use App\Entity\AnnonceTrouve;
use App\Form\AnnonceTrouveType;
use App\Repository\AnnonceTrouveRepository;
use App\Repository\TrouveurObjetRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/annonce/trouve')]
class AnnonceTrouveController extends AbstractController
{
    #[Route('/', name: 'app_annonce_trouve_index', methods: ['GET', 'POST'])]
    public function index(AnnonceTrouveRepository $annonceTrouveRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $annonceTrouve = $annonceTrouveRepository->findAll();

        $queryBuilder = $annonceTrouveRepository->createQueryBuilder('t')
        ->orderBy('t.id', 'DESC');

        $pagination = $paginator->paginate(
        $queryBuilder, /* QueryBuilder */
        $request->query->getInt('page', 1), /*page number*/
        18/*limit per page*/
        );


        
        if ($request->isMethod('POST')) {
            $annonceTrouveId = $request->request->get('annonceTrouve_id');
            if ($annonceTrouveId !== null) {
                $annonceTrouve = $annonceTrouveRepository->find($annonceTrouveId);
                if ($annonceTrouve === null) {
                    $this->addFlash('danger', 'L\'AnnonceTrouve avec cet ID n\'existe pas.');
                } else {
                    return $this->render('back/annonce_trouve/show.html.twig', [
                        'annonce_trouve' => $annonceTrouve,
                    ]);
                }
            }
        }


        return $this->render('back/annonce_trouve/index.html.twig', [
            'annonce_trouve' => $annonceTrouve,
             'pagination' => $pagination
        ]);
    }

    #[Route('/new', name: 'app_annonce_trouve_new', methods: ['GET', 'POST'])]
    public function new(Request $request, AnnonceTrouveRepository $annonceTrouveRepository,TrouveurObjetRepository $trouveurObjetRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
         
         
        $trouveur = $trouveurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);

        if (null == $trouveur) {
            return $this->redirectToRoute('app_trouveur_objet_new', [], Response::HTTP_SEE_OTHER); 
         }

        $annonceTrouve = new AnnonceTrouve();
        $form = $this->createForm(AnnonceTrouveType::class, $annonceTrouve);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $annonceTrouve->setDatePublication(new \DateTime())
                             //->setDemandeurObjet($this->getUser()->getId())
                              //->setDemandeurObjet($annonceRecherche->getDemandeurObjet())
                             ->setTrouveurObjet($trouveur)           
            ;

            $annonceTrouveRepository->save($annonceTrouve, true);

            return $this->redirectToRoute('app_annonce_trouve_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/annonce_trouve/new.html.twig', [
            'annonce_trouve' => $annonceTrouve,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
    }

    #[Route('/{id}', name: 'app_annonce_trouve_show', methods: ['GET'])]
    public function show(AnnonceTrouve $annonceTrouve): Response
    {
        return $this->render('back/annonce_trouve/show.html.twig', [
            'annonce_trouve' => $annonceTrouve,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_annonce_trouve_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, AnnonceTrouve $annonceTrouve, AnnonceTrouveRepository $annonceTrouveRepository,CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $form = $this->createForm(AnnonceTrouveType::class, $annonceTrouve);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $annonceTrouveRepository->save($annonceTrouve, true);

            return $this->redirectToRoute('app_annonce_trouve_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/annonce_trouve/edit.html.twig', [
            'annonce_trouve' => $annonceTrouve,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
    }

    #[Route('/{id}', name: 'app_annonce_trouve_delete', methods: ['POST'])]
    public function delete(Request $request, AnnonceTrouve $annonceTrouve, AnnonceTrouveRepository $annonceTrouveRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$annonceTrouve->getId(), $request->request->get('_token'))) {
            $annonceTrouveRepository->remove($annonceTrouve, true);
        }

        return $this->redirectToRoute('app_annonce_trouve_index', [], Response::HTTP_SEE_OTHER);
    }
}
