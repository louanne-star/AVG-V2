<?php

namespace App\Controller;

use App\Entity\Caillou;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{_locale<fr|en>}/cailloux', name: 'caillou_')]
class CaillouController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('caillou/index.html.twig');
    }

    #[Route('/faune', name: 'faune')]
    public function faune(EntityManagerInterface $entityManager): Response
    {
        return $this->afficher(Caillou::FAUNE, $entityManager);
    }

    #[Route('/flore', name: 'flore')]
    public function flore(EntityManagerInterface $entityManager): Response
    {
        return $this->afficher(Caillou::FLORE, $entityManager);
    }

    // même page pour faune et flore, seule la catégorie change
    private function afficher(string $categorie, EntityManagerInterface $entityManager): Response
    {
        $cailloux = $entityManager->getRepository(Caillou::class)
            ->findBy(['categorie' => $categorie], ['titre' => 'ASC']);

        return $this->render('caillou/liste.html.twig', [
            'categorie' => $categorie,
            'cailloux' => $cailloux,
        ]);
    }
}
