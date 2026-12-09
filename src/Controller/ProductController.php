<?php

namespace App\Controller;

use App\Service\ProductsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    private $productsService;

    public function __construct(ProductsService $productsService)
    {
        $this->productsService = $productsService;
    }

    #[Route('/product', name: 'product')]
    public function product(): Response
    {
        return $this->render('product/product.html.twig', [
            'products' => $this->productsService->getProducts(),
        ]);
    }
}