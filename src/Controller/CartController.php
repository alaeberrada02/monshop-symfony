<?php
namespace App\Controller;

use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/panier')]
class CartController extends AbstractController
{
    #[Route('/', name: 'cart_index')]
    public function index(RequestStack $rs, ProductRepository $repo): Response
    {
        $cart = $rs->getSession()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $qty) {
            $p = $repo->find($id);
            if (!$p) continue;
            $items[] = ['product' => $p, 'qty' => $qty, 'subtotal' => $p->getPrice() * $qty];
            $total += $p->getPrice() * $qty;
        }

        return $this->render('cart/index.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    #[Route('/add/{id}', name: 'cart_add')]
    public function add(int $id, CartService $cart): Response
    {
        $cart->add($id);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/decrement/{id}', name: 'cart_decrement')]
    public function decrement(int $id, CartService $cart): Response
    {
        $cart->decrement($id);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/remove/{id}', name: 'cart_remove')]
    public function remove(int $id, CartService $cart): Response
    {
        $cart->remove($id);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/clear', name: 'cart_clear')]
    public function clear(CartService $cart): Response
    {
        $cart->clear();
        return $this->redirectToRoute('cart_index');
    }
}
