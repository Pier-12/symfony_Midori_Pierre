<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Repository\EvenementRepository;
use App\Repository\ReservationRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/super-admin')]
// Double protection en plus de access_control, réservé au rôle le plus élevé
#[IsGranted('ROLE_SUPER_ADMIN')]
final class SuperAdminController extends AbstractController
{
    #[Route('/evenements-complets', name: 'app_super_admin_evenements_complets', methods: ['GET'])]
    public function evenementsComplets(EvenementRepository $evenementRepository): Response
    {
        return $this->render('super_admin/evenements_complets.html.twig', [
            'evenements' => $evenementRepository->findEvenementsComplets(),
        ]);
    }

    #[Route('/evenement/{id}/reservations', name: 'app_super_admin_reservations', methods: ['GET'])]
    public function reservations(Evenement $evenement, ReservationRepository $reservationRepository): Response
    {
        return $this->render('super_admin/reservations.html.twig', [
            'evenement' => $evenement,
            'reservations' => $reservationRepository->findByEvenement($evenement),
        ]);
    }

    #[Route('/inscrits-aujourdhui', name: 'app_super_admin_inscrits', methods: ['GET'])]
    public function inscritsAujourdhui(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('super_admin/inscrits.html.twig', [
            'utilisateurs' => $utilisateurRepository->findInscritsAujourdhui(),
        ]);
    }
}