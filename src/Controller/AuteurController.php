<?php

namespace App\Controller;

use App\Entity\Auteur;
use App\Form\Type\AuteurType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{_locale<fr|en>}/auteur', name: 'auteur_')]
class AuteurController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->redirectToRoute('auteur_liste');
    }

    #[Route('/liste', name: 'liste')]
    public function liste(EntityManagerInterface $entityManager): Response
    {
        $auteurs = $entityManager->getRepository(Auteur::class)->findBy([], ['nom' => 'ASC', 'prenom' => 'ASC']);

        return $this->render('auteur/liste.html.twig', [
            'auteurs' => $auteurs,
            'nb_min' => null,
        ]);
    }

    #[Route('/fiche/{slug}', name: 'fiche')]
    public function fiche(string $slug, EntityManagerInterface $entityManager): Response
    {
        $auteur = $entityManager->getRepository(Auteur::class)->findOneBy(['slug' => $slug]);
        if (!$auteur) {
            throw $this->createNotFoundException("Aucun auteur avec le slug ".$slug);
        }

        return $this->render('auteur/fiche.html.twig', [
            'auteur' => $auteur,
        ]);
    }

    #[Route('/ajout', name: 'ajout')]
    public function ajout(Request $request, EntityManagerInterface $entityManager): Response
    {
        $auteur = new Auteur();
        $form = $this->createForm(AuteurType::class, $auteur);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($auteur);
            $entityManager->flush();

            return $this->redirectToRoute('auteur_ajout_succes');
        }

        return $this->render('auteur/ajout.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/ajout_succes', name: 'ajout_succes')]
    public function ajoutSucces(): Response
    {
        return $this->render('auteur/ajout_succes.html.twig');
    }

    #[Route('/edition/{slug}', name: 'edition')]
    public function edition(string $slug, Request $request, EntityManagerInterface $entityManager): Response
    {
        $auteur = $entityManager->getRepository(Auteur::class)->findOneBy(['slug' => $slug]);
        if (!$auteur) {
            throw $this->createNotFoundException("Aucun auteur avec le slug ".$slug);
        }

        $form = $this->createForm(AuteurType::class, $auteur);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('auteur_fiche', ['slug' => $auteur->getSlug()]);
        }

        return $this->render('auteur/edition.html.twig', [
            'auteur' => $auteur,
            'form' => $form,
        ]);
    }

    
    #[Route('/recherche/plus-de/{nb<\d+>}', name: 'recherche_nb_livres')]
    public function rechercheNbLivres(int $nb, EntityManagerInterface $entityManager): Response
    {
        $auteurs = $entityManager->getRepository(Auteur::class)->findAvecPlusDeLivres($nb);

        return $this->render('auteur/liste.html.twig', [
            'auteurs' => $auteurs,
            'nb_min' => $nb,
        ]);
    }
}
