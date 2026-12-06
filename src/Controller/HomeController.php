<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'racine')]
    public function racine(): Response
    {
        return $this->redirectToRoute('home', ['_locale' => 'fr']);
    }

    #[Route('/{_locale<fr|en>}', name: 'home')]
    public function accueil(): Response
    {
        return $this->render('home/index.html.twig');
    }
}
