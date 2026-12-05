<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Evenement;
use App\Repository\EvenementRepository;
use App\Repository\ReservationRepository;

class EvenementController extends AbstractController
{
    // Afficher la fiche d'un événement
    #[Route('/evenement/{id}', name: 'app_evenement_show')]
    public function show(
        int $id,
        EvenementRepository $evenementRepository,
        ReservationRepository $reservationRepository
    ): Response {
        $evenement = $evenementRepository->find($id);

        if (!$evenement) {
            throw $this->createNotFoundException('Événement introuvable');
        }

        $placesReservees = $reservationRepository->compterPlacesReservees($evenement);
        $placesRestantes = $evenement->getNombrePlaces() - $placesReservees;

        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
            'placesRestantes' => $placesRestantes,
        ]);
    }
}
