<?php
namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    public function __construct(private RequestStack $requestStack) {}

    private function getCart(): array
    {
        return $this->requestStack->getSession()->get('cart', []);
    }

    private function saveCart(array $cart): void
    {
        $this->requestStack->getSession()->set('cart', $cart);
    }

    public function add(int $id): void
    {
        $cart = $this->getCart();
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        $this->saveCart($cart);
    }

    public function decrement(int $id): void
    {
        $cart = $this->getCart();
        if (!isset($cart[$id])) return;
        $cart[$id]--;
        if ($cart[$id] <= 0) unset($cart[$id]);
        $this->saveCart($cart);
    }

    public function remove(int $id): void
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->saveCart($cart);
    }

    public function clear(): void
    {
        $this->saveCart([]);
    }
}
