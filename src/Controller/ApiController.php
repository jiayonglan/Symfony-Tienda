<?php
namespace App\Controller;

use App\Service\ProductsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/api/productos')]
class ApiController extends AbstractController
{
    private ProductsService $productsService;

    public function __construct(ProductsService $productsService)
    {
        $this->productsService = $productsService;
    }

    #[Route('/{id}', name: 'api-get-producto', methods: ['GET'])]
    public function get(int $id): JsonResponse
    {
        $product = $this->productsService->getProduct($id);
        if (!$product) {
            return new JsonResponse([], JsonResponse::HTTP_NOT_FOUND);
        }

        return new JsonResponse($this->productsService->toArray($product), JsonResponse::HTTP_OK);
    }
}