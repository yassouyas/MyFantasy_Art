<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ressourcesController extends AbstractController
{
    #[Route('/centre', name: 'centre')]
    public function index(): Response
    {
        return $this->render('ressources/centreformation.html.twig', [
            'controller_name' => 'ressourcesController',
        ]);
    }
     #[Route('/videos', name: 'videos')]
    public function video(): Response
    {
        return $this->render('ressources/ressources.html.twig', [
            'controller_name' => 'ressourcesController',
        ]);
    }
}