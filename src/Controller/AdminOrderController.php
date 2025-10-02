<?php

namespace App\Controller;

use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/commandes')]
class AdminOrderController extends AbstractController
{
    #[Route('/', name: 'admin_order_index')]
    public function index(EntityManagerInterface $em): Response
    {
        // Utilise le nom du champ Doctrine, pas SQL
        $orders = $em->getRepository(Order::class)->createQueryBuilder('o')
            ->orderBy('o.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('admin/order/index.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/modifier/{id}', name: 'admin_order_edit')]
    public function edit(Order $order, Request $request, EntityManagerInterface $em): Response
    {
        $statusList = ['En attente', 'En préparation', 'Expédié'];

        if ($request->isMethod('POST')) {
            $order->setStatus($request->request->get('status'));
            $em->flush();

            $this->addFlash('success', 'Statut mis à jour.');
            return $this->redirectToRoute('admin_order_index');
        }

        return $this->render('admin/order/edit.html.twig', [
            'order' => $order,
            'statusList' => $statusList,
        ]);
    }
}
