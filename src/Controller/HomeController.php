<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/selam/{isim}', name: 'app_selam')]
    public function selam(string $isim): Response
    {
        return new Response("Selam " . $isim);

    }
    #[Route('/twig', name: 'app_twig')]
    public function twig(): Response
    {
        return $this->render('home/test.html.twig', [
            'isim' => 'Enes'
        ]);
    }

}
