<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WishlistController extends AbstractController
{
    #[Route('/wishlist', name: 'wishlist')]
    public function index(): Response
    {
        // Données de démonstration
        $wishlistItems = [
            [
                'id' => 1,
                'title' => 'Golden Hour',
                'artist' => 'Victoria Rose Park',
                'price' => 300.00,
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'addedDate' => new \DateTime('-2 days')
            ],
            [
                'id' => 4,
                'title' => 'Celestial Dreams',
                'artist' => 'Orion Starweaver',
                'price' => 350.00,
                'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'addedDate' => new \DateTime('-1 day')
            ]
        ];

        return $this->render('product/wishlist.html.twig', [
            'wishlistItems' => $wishlistItems,
            'pageTitle' => 'My Wishlist'
        ]);
    }
}