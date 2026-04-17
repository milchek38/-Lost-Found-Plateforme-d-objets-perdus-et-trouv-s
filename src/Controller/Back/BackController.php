<?php

namespace App\Controller\Back;



use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin')]
class BackController extends AbstractController
{
    #[Route('/', name: 'app_back')]
    public function index(): Response
    {
        $user = $this->getUser();


        
        return $this->render('back/index.html.twig',[
            'user' => $user,
        ]);
    }
    
  }
