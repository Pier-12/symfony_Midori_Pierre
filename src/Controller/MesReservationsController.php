<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class MesReservationsController extends AbstractController
{
    // Afficher les réservations de l'utilisateur connecté
    #[Route('/mes-reservations', name: 'app_mes_reservations')]
    #[IsGranted('ROLE_USER')]
    public function index(ReservationRepository $reservationRepository): Response
    {
        $utilisateur = $this->getUser();

        $reservations = $reservationRepository->findByUtilisateur($utilisateur);

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
        ]);
    }
}