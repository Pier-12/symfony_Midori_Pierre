<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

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

    // Annuler une réservation
    #[Route('/mes-reservations/{id}/annuler', name: 'app_reservation_cancel', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function annuler(
        Reservation $reservation,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier que la réservation appartient à l'utilisateur connecté
        if ($reservation->getUtilisateur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // verifie le jeton CSRF
        if ($this->isCsrfTokenValid('annuler' . $reservation->getId(), $request->request->get('_token'))) {
            $reservation->setEtat(false);
            $entityManager->flush();

            $this->addFlash('success', 'flash.reservation.annulation_succes');
        } else {
            $this->addFlash('error', 'flash.reservation.annulation_echec');
    }

        return $this->redirectToRoute('app_mes_reservations');
    }
}