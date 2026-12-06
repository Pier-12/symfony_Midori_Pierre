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


    // Afficher tous les événements à venir
    #[Route('/evenements', name: 'app_evenements')]
    public function index(
        EvenementRepository $evenementRepository,
        ReservationRepository $reservationRepository
    ): Response {
        $evenements = $evenementRepository->findEvenementsAvenir(null);

        $placesRestantes = [];

        foreach ($evenements as $evenement) {
            $placesReservees = $reservationRepository->compterPlacesReservees($evenement);

            $placesRestantes[$evenement->getId()] =
                $evenement->getNombrePlaces() - $placesReservees;
        }

        return $this->render('evenement/index.html.twig', [
            'evenements' => $evenements,
            'placesRestantes' => $placesRestantes,
        ]);
    }
}
