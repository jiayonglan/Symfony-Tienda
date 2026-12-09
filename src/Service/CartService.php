<?php
namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    private const KEY = '_cart';
    private $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function getSession()
    {
        return $this->requestStack->getSession();
    }

    // Array asociativo: id del producto => cantidad
    public function getCart(): array
    {
        return $this->getSession()->get(self::KEY, []);
    }

    public function add(int $id, int $quantity = 1)
    {
        $cart = $this->getCart();
        // Sólo añadimos si no está ya
        if (!array_key_exists($id, $cart)) {
            $cart[$id] = $quantity;
        }
        $this->getSession()->set(self::KEY, $cart);
    }

    // Cambia la cantidad de un producto que ya está en el carro
    public function update(int $id, int $quantity)
    {
        $cart = $this->getCart();
        if (array_key_exists($id, $cart)) {
            $cart[$id] = $quantity;
            $this->getSession()->set(self::KEY, $cart);
        }
    }

    // Elimina un producto del carro
    public function delete(int $id)
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->getSession()->set(self::KEY, $cart);
    }

    // Total de unidades en el carro
    public function totalItems(): int
    {
        return array_sum($this->getCart());
    }
}