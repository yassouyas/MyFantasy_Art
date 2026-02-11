<?php
// src/Controller/ProductController.php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'product')]
    public function marketplace(): Response
    {
        $marketplaceData = [
            'featuredProducts' => [
                [
                    'id' => 1,
                    'title' => 'Golden Hour',
                    'price' => 300.00,
                    'artist' => 'Victoria Rose Park',
                    'image' => 'golden-hour.jpg',
                    'category' => 'Prints',
                    'isLimited' => true,
                    'isBestSeller' => true
                ],
                [
                    'id' => 2,
                    'title' => 'Step Into The Wild',
                    'price' => 275.00,
                    'artist' => 'Luna Silverwood',
                    'image' => 'wild.jpg',
                    'category' => 'Prints',
                    'isLimited' => false,
                    'isBestSeller' => true
                ],
                [
                    'id' => 3,
                    'title' => 'Eden\'s Garden',
                    'price' => 325.00,
                    'artist' => 'Victoria Rose Park',
                    'image' => 'eden.jpg',
                    'category' => 'Prints',
                    'isLimited' => false,
                    'isBestSeller' => false
                ],
                [
                    'id' => 4,
                    'title' => 'Celestial Dreams',
                    'price' => 350.00,
                    'artist' => 'Orion Starweaver',
                    'image' => 'celestial.jpg',
                    'category' => 'Prints',
                    'isLimited' => true,
                    'isBestSeller' => false
                ],
                [
                    'id' => 5,
                    'title' => 'Mystic Falls',
                    'price' => 280.00,
                    'artist' => 'Faye Willow',
                    'image' => 'mystic.jpg',
                    'category' => 'Original',
                    'isLimited' => false,
                    'isBestSeller' => false
                ],
                [
                    'id' => 6,
                    'title' => 'Dragonborn Warrior',
                    'price' => 400.00,
                    'artist' => 'ArtemisDreamer',
                    'image' => 'warrior.jpg',
                    'category' => 'Original',
                    'isLimited' => false,
                    'isBestSeller' => true
                ]
            ],
            'categories' => [
                'All',
                'Prints',
                'Originals', 
                'Digital Downloads',
                'Merchandise',
                'Limited Editions'
            ],
            'pageTitle' => 'Marketplace'
        ];

        return $this->render('product/marketplace.html.twig', [
            'marketplace' => $marketplaceData
        ]);
    }

    #[Route('/marketplace/product/{id}', name: 'product_single', requirements: ['id' => '\d+'])]
    public function singleProduct(int $id): Response
    {
        $product = [
            'id' => $id,
            'title' => 'Golden Hour',
            'description' => 'A magical artwork capturing the ethereal beauty of twilight in an enchanted forest. Each brushstroke contains a hint of fairy dust, shimmering in the low light. This piece was inspired by the mystical moments when day meets night in ancient woodlands.',
            'price' => 300.00,
            'originalPrice' => 350.00,
            'stock' => 5,
            'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
            'images' => [
                'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1518709268805-4e9042af2176?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
            ],
            'isLimited' => true,
            'isBestSeller' => true,
            'dimensions' => '24" x 36" (60cm x 90cm)',
            'materials' => ['Archival Paper', 'Eco-friendly Ink', 'Fairy Dust Infusion'],
            'category' => [
                'name' => 'Fantasy Prints'
            ],
            'artist' => [
                'name' => 'Victoria Rose Park',
                'avatar' => 'logo1.png',
                'rating' => 5,
                'reviewCount' => 42,
                'bio' => 'Fantasy artist specializing in magical landscapes and ethereal scenes.'
            ],
            'variants' => [
                [
                    'id' => 1,
                    'name' => 'Standard Print',
                    'colorCode' => '#D4A045',
                    'price' => 300.00,
                    'stock' => 5
                ],
                [
                    'id' => 2,
                    'name' => 'Deluxe Framed',
                    'colorCode' => '#B8A5F3',
                    'price' => 450.00,
                    'stock' => 2
                ],
                [
                    'id' => 3,
                    'name' => 'Premium Canvas',
                    'colorCode' => '#5CDB95',
                    'price' => 600.00,
                    'stock' => 0
                ]
            ]
        ];

        $relatedProducts = [
            [
                'id' => 2,
                'title' => 'Step Into The Wild',
                'price' => 275.00,
                'image' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'artist' => ['name' => 'Luna Silverwood'],
                'isBestSeller' => true,
                'isLimited' => false
            ],
            [
                'id' => 3,
                'title' => 'Eden\'s Garden',
                'price' => 325.00,
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'artist' => ['name' => 'Victoria Rose Park'],
                'isBestSeller' => false,
                'isLimited' => false
            ],
            [
                'id' => 4,
                'title' => 'Celestial Dreams',
                'price' => 350.00,
                'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'artist' => ['name' => 'Orion Starweaver'],
                'isBestSeller' => false,
                'isLimited' => true
            ],
            [
                'id' => 5,
                'title' => 'Mystic Falls',
                'price' => 280.00,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'artist' => ['name' => 'Faye Willow'],
                'isBestSeller' => false,
                'isLimited' => false
            ]
        ];

        return $this->render('product/product.html.twig', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    #[Route('/cart', name: 'cart')]
    public function cart(): Response
    {
        $cartData = [
            'items' => [
                [
                    'id' => 1,
                    'title' => 'Golden Hour',
                    'artist' => 'Victoria Rose Park',
                    'price' => 300.00,
                    'quantity' => 1,
                    'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
                ],
                [
                    'id' => 4,
                    'title' => 'Celestial Dreams',
                    'artist' => 'Orion Starweaver',
                    'price' => 350.00,
                    'quantity' => 1,
                    'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
                ]
            ],
            'subtotal' => 650.00,
            'shipping' => 0.00,
            'total' => 650.00
        ];

        return $this->render('product/cart.html.twig', [
            'cart' => $cartData
        ]);
    }

    #[Route('/checkout', name: 'checkout')]
    public function checkout(): Response
    {
        $checkoutData = [
            'cart' => [
                'items' => [
                    [
                        'id' => 1,
                        'title' => 'Golden Hour',
                        'artist' => 'Victoria Rose Park',
                        'price' => 300.00,
                        'quantity' => 1,
                        'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
                    ],
                    [
                        'id' => 4,
                        'title' => 'Celestial Dreams',
                        'artist' => 'Orion Starweaver',
                        'price' => 350.00,
                        'quantity' => 1,
                        'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
                    ]
                ],
                'subtotal' => 650.00,
                'shipping' => 0.00,
                'tax' => 0.00,
                'total' => 650.00
            ],
            'shippingMethods' => [
                [
                    'id' => 1,
                    'name' => 'Standard Shipping',
                    'description' => '7-14 business days',
                    'price' => 0.00,
                    'selected' => true
                ],
                [
                    'id' => 2,
                    'name' => 'Express Shipping',
                    'description' => '3-5 business days',
                    'price' => 15.00,
                    'selected' => false
                ],
                [
                    'id' => 3,
                    'name' => 'Magical Express',
                    'description' => 'Next day delivery with fairy dust',
                    'price' => 30.00,
                    'selected' => false
                ]
            ],
            'paymentMethods' => [
                'credit_card' => 'Credit/Debit Card',
                'paypal' => 'PayPal',
                'stripe' => 'Stripe',
                'bank_transfer' => 'Bank Transfer'
            ],
            'discountCode' => 'MYFANTASY10'
        ];

        return $this->render('product/checkout.html.twig', [
            'checkout' => $checkoutData
        ]);
    }

    #[Route('/commande/confirmation', name: 'order_confirm')]
    public function orderConfirm(): Response
    {
        $orderData = [
            'orderId' => 'MF-' . date('Ymd') . '-' . rand(1000, 9999),
            'date' => new \DateTime(),
            'customer' => [
                'name' => 'Aragorn Son of Arathorn',
                'email' => 'aragorn@gondor.com',
                'phone' => '+1234567890'
            ],
            'items' => [
                [
                    'id' => 1,
                    'title' => 'Golden Hour',
                    'artist' => 'Victoria Rose Park',
                    'price' => 300.00,
                    'quantity' => 1,
                    'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
                ],
                [
                    'id' => 4,
                    'title' => 'Celestial Dreams',
                    'artist' => 'Orion Starweaver',
                    'price' => 350.00,
                    'quantity' => 1,
                    'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'
                ]
            ],
            'shipping' => [
                'method' => 'Standard Shipping',
                'cost' => 0.00,
                'address' => [
                    'street' => '123 Rivendell Street',
                    'city' => 'Minas Tirith',
                    'province' => 'Gondor',
                    'country' => 'Middle-earth',
                    'postalCode' => 'MT12345'
                ]
            ],
            'payment' => [
                'method' => 'Credit Card',
                'cardLastFour' => '4242',
                'status' => 'Paid'
            ],
            'summary' => [
                'subtotal' => 650.00,
                'shipping' => 0.00,
                'tax' => 0.00,
                'discount' => 65.00,
                'total' => 585.00
            ],
            'status' => 'processing',
            'estimatedDelivery' => (new \DateTime())->modify('+7 days')->format('F j, Y')
        ];

        return $this->render('product/commande.html.twig', [
            'order' => $orderData
        ]);
    }

    #[Route('/commande', name: 'commande')]
    public function commande(): Response
    {
        // Redirection vers la confirmation
        return $this->redirectToRoute('order_confirm');
    }
    #[Route('/marketplace/checkout', name: 'old_checkout_redirect')]
public function oldCheckoutRedirect(): Response
{
    // Redirection temporaire pour les anciens liens
    return $this->redirectToRoute('checkout');
}
}