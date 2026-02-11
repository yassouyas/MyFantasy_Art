<?php
// src/Controller/DefaultController.php ou HomeController.php

namespace App\Controller;

use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(PostRepository $postRepository): Response
    {
        // Récupérer tous les posts publiés, triés par date (les plus récents d'abord)
        $posts = $postRepository->findBy(
            ['status' => 'published'], 
            ['createdAt' => 'DESC']
        );

        return $this->render('home/index.html.twig', [
            'posts' => $posts,
        ]);
    }


    
    #[Route('/welcome', name: 'welcome')]
    public function about(): Response
    {
        // Crée d'abord le fichier templates/about/index.html.twig
        return $this->render('welcome.html.twig');
    }
    
    #[Route('/gallery', name: 'gallery')]
    public function gallery(): Response
    {
        return $this->render('gallery/index.html.twig');
    }
    
    #[Route('/events', name: 'event')]
    public function event(): Response
    {
        return $this->render('event/index.html.twig');
    }
    
    #[Route('/ticket', name: 'ticket')]
    public function ticket(): Response
    {
        return $this->render('ticket/index.html.twig');
    }
    
    #[Route('/blog', name: 'blog')]
    public function blog(): Response
    {
        return $this->render('blog/blog.html.twig');
    }
    
    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('contact/index.html.twig');
    }
}