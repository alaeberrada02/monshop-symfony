<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestSessionController extends AbstractController
{
    #[Route('/test-session', name: 'test_session')]
    public function index(SessionInterface $session): Response
    {
        $session->set('test_key', 'Ça marche 🎉');
        return new Response('✅ Session test OK – la session fonctionne');
    }
}
