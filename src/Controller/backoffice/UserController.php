<?php

namespace App\Controller\backoffice;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/backoffice/users', name: 'backoffice_users')]
    public function index(): Response
    {
        // Fake users (pas de DB)
        $users = [
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@test.com',
                'role' => 'ROLE_ADMIN'
            ],
            [
                'id' => 2,
                'name' => 'Yasmine',
                'email' => 'yasmine@test.com',
                'role' => 'ROLE_USER'
            ],
            [
                'id' => 3,
                'name' => 'Client',
                'email' => 'client@test.com',
                'role' => 'ROLE_USER'
            ],
        ];

        return $this->render('backoffice/users.html.twig', [
            'users' => $users
        ]);
    }
}
