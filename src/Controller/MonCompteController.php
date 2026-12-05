<?php

namespace App\Controller;

use App\Form\CompteType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class MonCompteController extends AbstractController
{
    // Modifier les informations du compte
    #[Route('/mon-compte', name: 'app_mon_compte')]
    #[IsGranted('ROLE_USER')]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $utilisateur = $this->getUser();

        $form = $this->createForm(CompteType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Vos informations ont été modifiées.');

            return $this->redirectToRoute('app_mon_compte');
        }

        return $this->render('compte/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}