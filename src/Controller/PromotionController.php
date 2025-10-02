<?php

namespace App\Controller;

use App\Entity\Promotion;
use App\Form\PromotionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/promotions')]
class PromotionController extends AbstractController
{
    #[Route('/', name: 'admin_promotion_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $promotions = $em->getRepository(Promotion::class)->findAll();

        return $this->render('admin/promotion/index.html.twig', [
            'promotions' => $promotions,
        ]);
    }

    #[Route('/new', name: 'admin_promotion_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $promotion = new Promotion();
        $form = $this->createForm(PromotionType::class, $promotion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($promotion);
            $em->flush();

            $this->addFlash('success', 'Code promo créé.');
            return $this->redirectToRoute('admin_promotion_index');
        }

        return $this->render('admin/promotion/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/edit/{id}', name: 'admin_promotion_edit')]
    public function edit(Promotion $promotion, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PromotionType::class, $promotion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Code promo mis à jour.');
            return $this->redirectToRoute('admin_promotion_index');
        }

        return $this->render('admin/promotion/edit.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
