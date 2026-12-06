<?php

namespace App\Controller;

use App\Entity\Bookmark;
use App\Form\Type\BookmarkType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{_locale<fr|en>}/marque-pages', name: 'marque_pages_')]
class MarquePagesController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->redirectToRoute('marque_pages_liste');
    }

    #[Route('/liste', name: 'liste')]
    public function liste(EntityManagerInterface $entityManager): Response
    {
        $bookmarks = $entityManager->getRepository(Bookmark::class)->findAll();

        return $this->render('marque_pages/liste.html.twig', [
            'bookmarks' => $bookmarks,
        ]);
    }

    #[Route('/detail/{id<\d+>}', name: 'detail')]
    public function detail(int $id, EntityManagerInterface $entityManager): Response
    {
        $bookmark = $entityManager->getRepository(Bookmark::class)->find($id);

        if (!$bookmark) {
            throw $this->createNotFoundException("Aucun marque-page avec l'id ".$id);
        }

        return $this->render('marque_pages/detail.html.twig', [
            'bookmark' => $bookmark,
        ]);
    }

    #[Route('/ajout', name: 'ajout')]
    public function ajout(Request $request, EntityManagerInterface $entityManager): Response
    {
        $bookmark = new Bookmark();
        $form = $this->createForm(BookmarkType::class, $bookmark);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($bookmark);
            $entityManager->flush();

            return $this->redirectToRoute('marque_pages_detail', ['id' => $bookmark->getId()]);
        }

        return $this->render('marque_pages/ajout.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/edition/{id<\d+>}', name: 'edition')]
    public function edition(int $id, Request $request, EntityManagerInterface $entityManager): Response
    {
        $bookmark = $entityManager->getRepository(Bookmark::class)->find($id);
        if (!$bookmark) {
            throw $this->createNotFoundException("Aucun marque-page avec l'id ".$id);
        }

        $form = $this->createForm(BookmarkType::class, $bookmark);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('marque_pages_detail', ['id' => $bookmark->getId()]);
        }

        return $this->render('marque_pages/edition.html.twig', [
            'bookmark' => $bookmark,
            'form' => $form,
        ]);
    }
}
