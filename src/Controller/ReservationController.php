<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ReservationController extends AbstractController
{
    // Réserver des places pour un événement
    #[Route('/evenement/{id}/reservation', name: 'app_reservation_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(
        Evenement $evenement,
        Request $request,
        ReservationRepository $reservationRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $reservation = new Reservation();

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Calculer les places déjà réservées
            $placesReservees = $reservationRepository->compterPlacesReservees($evenement);

            // Calculer les places encore disponibles
            $placesRestantes = $evenement->getNombrePlaces() - $placesReservees;

            // Vérifier qu'il reste assez de places
            if ($reservation->getNombrePlaces() > $placesRestantes) {
                $this->addFlash('error', 'flash.reservation.places_insuffisantes');
            } else {
                // Associer automatiquement l'utilisateur et l'événement
                $reservation->setUtilisateur($this->getUser());
                $reservation->setEvenement($evenement);

                $entityManager->persist($reservation);
                $entityManager->flush();

                $this->addFlash('success', 'flash.reservation.succes');

                return $this->redirectToRoute('app_evenement_show', [
                    'id' => $evenement->getId(),
                ]);
            }
        }

        $placesReservees = $reservationRepository->compterPlacesReservees($evenement);
        $placesRestantes = $evenement->getNombrePlaces() - $placesReservees;

        return $this->render('reservation/new.html.twig', [
            'form' => $form->createView(),
            'evenement' => $evenement,
            'placesRestantes' => $placesRestantes,
        ]);
    }
}