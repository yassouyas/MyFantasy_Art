<?php

namespace App\Controller;

use App\Entity\Post;
use App\Entity\Blog;
use App\Repository\PostRepository;
use App\Repository\BlogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'profile')]
    public function index(PostRepository $postRepository, BlogRepository $blogRepository): Response
    {
        // Récupérer les posts de l'utilisateur connecté
        $posts = $postRepository->findBy(['user' => $this->getUser()], ['createdAt' => 'DESC']);
        
        // Récupérer les blogs (vous pouvez ajouter une relation user dans l'entité Blog si besoin)
        $blogs = $blogRepository->findAll();

        return $this->render('profile/profile.html.twig', [
            'posts' => $posts,
            'blogs' => $blogs,
            'user' => $this->getUser(),
        ]);
    }
}