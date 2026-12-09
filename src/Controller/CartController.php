<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Service\CartService;
use App\Service\ProductsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/cart')]
class CartController extends AbstractController
{
    private $repository;
    private $productsService;
    private $cart;

    // Symfony inyecta los servicios como dependencias
    public function __construct(ProductRepository $repository, ProductsService $productsService, CartService $cart)
    {
        $this->repository = $repository;
        $this->productsService = $productsService;
        $this->cart = $cart;
    }

    #[Route('/', name: 'app_cart')]
    public function index(): Response
    {
        $products = $this->repository->getFromCart($this->cart);

        // Hay que añadir la cantidad de cada producto
        $items = [];
        $totalCart = 0;
        foreach ($products as $product) {
            $item = [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'price' => $product->getPrice(),
                'photo' => $product->getPhoto(),
                'quantity' => $this->cart->getCart()[$product->getId()],
            ];
            // Actualizamos el total
            $totalCart += $item['quantity'] * $item['price'];
            $items[] = $item;
        }

        return $this->render('cart/index.html.twig', [
            'items' => $items,
            'totalCart' => $totalCart,
        ]);
    }

    #[Route('/add', name: 'cart_add', methods: ['POST'])]
    public function cart_add(Request $request): JsonResponse
    {
        // Id del producto, tomado del cuerpo de la petición
        $id = $request->request->getInt('id');
        $product = $this->productsService->getProduct($id);
        if (!$product) {
            return new JsonResponse([], JsonResponse::HTTP_NOT_FOUND);
        }

        $this->cart->add($id, 1);

        $data = $this->productsService->toCartItem($product);
        $data['totalItems'] = $this->cart->totalItems();

        return $this->json($data, JsonResponse::HTTP_CREATED);
    }

    // PATCH se usa para modificar elementos
    #[Route('/update', name: 'cart_update', methods: ['PATCH'])]
    public function cart_update(Request $request): JsonResponse
    {
        $id = $request->request->getInt('id');
        // Como mínimo, 1 unidad
        $quantity = max(1, $request->request->getInt('quantity'));

        $product = $this->productsService->getProduct($id);
        if (!$product) {
            return new JsonResponse([], JsonResponse::HTTP_NOT_FOUND);
        }

        $this->cart->update($id, $quantity);

        $data = $this->productsService->toCartItem($product);
        $data['totalItems'] = $this->cart->totalItems();

        return $this->json($data, JsonResponse::HTTP_OK);
    }

    #[Route('/delete', name: 'cart_delete', methods: ['DELETE'])]
    public function cart_delete(Request $request): JsonResponse
    {
        $id = $request->request->getInt('id');

        $this->cart->delete($id);

        return $this->json([
            'totalItems' => $this->cart->totalItems(),
            'totalCart' => $this->totalCart(),
        ], JsonResponse::HTTP_OK);
    }

    // Importe total de lo que hay en el carro
    private function totalCart(): float
    {
        $total = 0;
        foreach ($this->repository->getFromCart($this->cart) as $product) {
            $total += $product->getPrice() * $this->cart->getCart()[$product->getId()];
        }
        return $total;
    }
}