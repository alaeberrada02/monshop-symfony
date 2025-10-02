<?php
namespace App\Controller;

use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/order')]
#[IsGranted('ROLE_USER')]
class OrderController extends AbstractController
{
    #[Route('/summary', name: 'order_summary')]
    public function summary(RequestStack $rs, ProductRepository $repo): Response
    {
        $cart = $rs->getSession()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $qty) {
            $p = $repo->find($id);
            if (!$p) continue;
            $subtotal = $p->getPrice() * $qty;
            $items[] = ['product' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        return $this->render('order/summary.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    #[Route('/confirm', name: 'order_confirm')]
    public function confirm(CartService $cart): Response
    {
        $cart->clear();
        $this->addFlash('success', 'Commande confirmée ✔️ (démo)');
        return $this->redirectToRoute('app_home');
    }
}
