<?php

namespace App\Controller\Back;

use App\Entity\User;
use App\Form\UserType;
use App\Form\UserTypeAdminEdit;
use App\Repository\UserRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/admin/user')]
class UserController extends AbstractController
{
    #[Route('/', name: 'app_user_index', methods: ['GET', 'POST'])]
    public function index(UserRepository $userRepository,PaginatorInterface $paginator,Request $request): Response
    {

        $user = $userRepository->findAll();
    
        $queryBuilder = $userRepository->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC');
    
        $pagination = $paginator->paginate(
            $queryBuilder, /* QueryBuilder */
            $request->query->getInt('page', 1), /*page number*/
            18/*limit per page*/
        );
    
        if ($request->isMethod('POST')) {
            $userId = $request->request->get('user_id');
            if ($userId !== null) {
                $user = $userRepository->find($userId);
                if ($user === null) {
                    $this->addFlash('danger', 'L\'Utilisateur avec cet ID n\'existe pas.');
                } else {
                    return $this->render('back/user/show.html.twig', [
                        'user' => $user,
                    ]);
                }
            }
        }


        return $this->render('back/user/index.html.twig', [
            'users' => $user,
            'pagination' => $pagination
        ]);
    }

    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, UserRepository $userRepository,UserPasswordHasherInterface $encoder,CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user,[
            'admin' => true
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $password = $encoder->hashPassword($user,
            $user->getPassword());

            $user->setPassword($password);

            $userRepository->save($user, true);

            return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/user/new.html.twig', [
            'user' => $user,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
    }

    #[Route('/{id}', name: 'app_user_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        return $this->render('back/user/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, UserRepository $userRepository,UserPasswordHasherInterface $encoder,CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $form = $this->createForm(UserTypeAdminEdit::class,$user,[
            'admin'=> true
        ]);
        
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            // $password = $encoder->hashPassword($user,
            // $user->getPassword());
            
            // $user->setPassword($password);
            $userRepository->save($user, true);

            return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('back/user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
            'csrf_token' => $csrfTokenManager->getToken('authenticate')->getValue()
        ]);
    }

    #[Route('/{id}', name: 'app_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, UserRepository $userRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->request->get('_token'))) {
            $userRepository->remove($user, true);
        }

        return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
    }
}
