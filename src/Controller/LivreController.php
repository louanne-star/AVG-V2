<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Form\Type\LivreType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{_locale<fr|en>}/livre', name: 'livre_')]
class LivreController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->redirectToRoute('livre_liste');
    }

    #[Route('/liste', name: 'liste')]
    public function liste(EntityManagerInterface $entityManager): Response
    {
        $livres = $entityManager->getRepository(Livre::class)->findBy([], ['titre' => 'ASC']);

        return $this->render('livre/liste.html.twig', [
            'livres' => $livres,
            'lettre' => null,
        ]);
    }

    #[Route('/fiche/{slug}', name: 'fiche')]
    public function fiche(string $slug, EntityManagerInterface $entityManager): Response
    {
        $livre = $entityManager->getRepository(Livre::class)->findOneBy(['slug' => $slug]);
        if (!$livre) {
            throw $this->createNotFoundException('Aucun livre avec le slug '.$slug);
        }

        return $this->render('livre/fiche.html.twig', [
            'livre' => $livre,
        ]);
    }

    #[Route('/ajout', name: 'ajout')]
    public function ajout(Request $request, EntityManagerInterface $entityManager): Response
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($livre);
            $entityManager->flush();

            return $this->redirectToRoute('livre_ajout_succes');
        }

        return $this->render('livre/ajout.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/ajout_succes', name: 'ajout_succes')]
    public function ajoutSucces(): Response
    {
        return $this->render('livre/ajout_succes.html.twig');
    }

    #[Route('/edition/{slug}', name: 'edition')]
    public function edition(string $slug, Request $request, EntityManagerInterface $entityManager): Response
    {
        $livre = $entityManager->getRepository(Livre::class)->findOneBy(['slug' => $slug]);
        if (!$livre) {
            throw $this->createNotFoundException('Aucun livre avec le slug '.$slug);
        }

        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            // le slug peut changer si on modifie le titre
            return $this->redirectToRoute('livre_fiche', ['slug' => $livre->getSlug()]);
        }

        return $this->render('livre/edition.html.twig', [
            'livre' => $livre,
            'form' => $form,
        ]);
    }

    // livres qui commencent par une lettre
    #[Route('/recherche/lettre/{lettre}', name: 'recherche_lettre', requirements: ['lettre' => '[A-Za-z]'])]
    public function rechercheLettre(string $lettre, EntityManagerInterface $entityManager): Response
    {
        $livres = $entityManager->getRepository(Livre::class)->findByPremiereLettre($lettre);

        return $this->render('livre/liste.html.twig', [
            'livres' => $livres,
            'lettre' => strtoupper($lettre),
        ]);
    }

    // nombre de livres
    #[Route('/recherche/nombre', name: 'nombre')]
    public function nombre(EntityManagerInterface $entityManager): Response
    {
        return $this->render('livre/nombre.html.twig', [
            'nombre' => $entityManager->getRepository(Livre::class)->compterLivres(),
        ]);
    }
}
