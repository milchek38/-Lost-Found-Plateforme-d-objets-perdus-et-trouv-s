<?php

namespace App\Controller\Back;

use App\Entity\AnnonceRecherche;
use App\Form\AnnonceRechercheType;
use Knp\Component\Pager\PaginatorInterface;
use App\Repository\DemandeurObjetRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\AnnonceRechercheRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/annonce/recherche')]
class AnnonceRechercheController extends AbstractController
{
    #[Route('/', name: 'app_annonce_recherche_index', methods: ['GET', 'POST'])]
    public function index(AnnonceRechercheRepository $annonceRechercheRepository, PaginatorInterface $paginator, Request $request): Response
    {        
        $annonceRecherche = $annonceRechercheRepository->findAll();

        $queryBuilder = $annonceRechercheRepository->createQueryBuilder('t')
        ->orderBy('t.id', 'DESC');

        $pagination = $paginator->paginate(
        $queryBuilder, /* QueryBuilder */
        $request->query->getInt('page', 1), /*page number*/
        18/*limit per page*/
        );


        
        if ($request->isMethod('POST')) {
            $annonceRechercheId = $request->request->get('annonceRecherche_id');
            if ($annonceRechercheId !== null) {
                $annonceRecherche = $annonceRechercheRepository->find($annonceRechercheId);
                if ($annonceRecherche === null) {
                    $this->addFlash('danger', 'L\'AnnonceRecherche avec cet ID n\'existe pas.');
                } else {
                    return $this->render('back/annonce_recherche/show.html.twig', [
                        'annonce_recherche' => $annonceRecherche,
                    ]);
                }
            }
        }
    


        return $this->render('back/annonce_recherche/index.html.twig', [
            'annonce_recherche' => $annonceRecherche,
            'pagination' => $pagination
           
        ]);
    }

    #[Route('/new', name: 'app_annonce_recherche_new', methods: ['GET', 'POST'])]
    public function new(Request $request, AnnonceRechercheRepository $annonceRechercheRepository, DemandeurObjetRepository $demandeurObjetRepository, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
         // On limite l'accès à la page uniquement à une personne connecté.
         //if (!$this->getUser()) {
           // return $this->redirectToRoute('app_login');
         //}
             
             $demandeur = $demandeurObjetRepository->findOneBy(['idUser'=>$this->getUser()->getId()],['id' => 'DESC']);

            

            
            //dd($this->getUser()->getId());
            //dd($demandeur);

            if (null == $demandeur) {
               return $this->redirectToRoute('app_demandeur_objet_new', [], Response::HTTP_SEE_OTHER); 
            }
            
        
        $annonceRecherche = new AnnonceRecherche();
        $form = $this->createForm(AnnonceRechercheType::class, $annonceRecherche);
        $form->handleRequest($request);
        

        if ($form->isSubmitted() && $form->isValid()) {
            $annonceRecherche->setDatePublication(new \DateTime())
                             //->setDemandeurObjet($this->getUser()->getId())
                              //->setDemandeurObjet($annonceRecherche->getDemandeurObjet())
                             ->setDemandeurObjet($demandeur)           
            ;

            $annonceRechercheRepository->save($annonceRecherche, true);

            return $this->redirectToRoute('app_annonce_recherche_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/annonce_recherche/new.html.twig', [
            'annonce_recherche' => $annonceRecherche,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
            
        ]);
    }

    #[Route('/{id}', name: 'app_annonce_recherche_show', methods: ['GET'])]
    public function show(AnnonceRecherche $annonceRecherche): Response
    {
        return $this->render('back/annonce_recherche/show.html.twig', [
            'annonce_recherche' => $annonceRecherche,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_annonce_recherche_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, AnnonceRecherche $annonceRecherche, AnnonceRechercheRepository $annonceRechercheRepository,CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $form = $this->createForm(AnnonceRechercheType::class, $annonceRecherche);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $annonceRechercheRepository->save($annonceRecherche, true);

            return $this->redirectToRoute('app_annonce_recherche_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/annonce_recherche/edit.html.twig', [
            'annonce_recherche' => $annonceRecherche,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()

        ]);
    }

    #[Route('/{id}', name: 'app_annonce_recherche_delete', methods: ['POST'])]
    public function delete(Request $request, AnnonceRecherche $annonceRecherche, AnnonceRechercheRepository $annonceRechercheRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$annonceRecherche->getId(), $request->request->get('_token'))) {
            $annonceRechercheRepository->remove($annonceRecherche, true);
        }

        return $this->redirectToRoute('app_annonce_recherche_index', [], Response::HTTP_SEE_OTHER);
    }
}
