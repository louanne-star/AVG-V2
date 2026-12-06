<?php

namespace App\Controller;

use App\Entity\Employe;
use App\Form\Type\EmployeType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{_locale<fr|en>}/employe', name: 'employe_')]
class EmployeController extends AbstractController
{
    #[Route('/ajout', name: 'ajout')]
    public function ajout(Request $request, EntityManagerInterface $entityManager): Response
    {
        $employe = new Employe();
        $form = $this->createForm(EmployeType::class, $employe);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // l'adresse est enregistrée aussi grâce au cascade persist
            $entityManager->persist($employe);
            $entityManager->flush();

            return $this->redirectToRoute('employe_ajout_succes');
        }

        return $this->render('employe/ajout.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/ajout_succes', name: 'ajout_succes')]
    public function ajoutSucces(): Response
    {
        return $this->render('employe/ajout_succes.html.twig');
    }
}
