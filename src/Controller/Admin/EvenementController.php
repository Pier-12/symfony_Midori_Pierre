<?php

namespace App\Controller\Admin;

use App\Entity\Evenement;
use App\Form\EvenementType;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/evenement')]
// Double protection en plus de access_control
#[IsGranted('ROLE_ADMIN')]
final class EvenementController extends AbstractController
{
    public function __construct(
        private TranslatorInterface $translator,
        private SluggerInterface $slugger,
        // Dossier défini dans services.yaml, jamais écrit en dur dans le contrôleur
        #[Autowire('%affiches_directory%')] private string $affichesDirectory,
    ) {
    }

    #[Route(name: 'app_admin_evenement_index', methods: ['GET'])]
    public function index(EvenementRepository $evenementRepository): Response
    {
        return $this->render('admin/evenement/index.html.twig', [
            'evenements' => $evenementRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_evenement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->enregistrerAffiche($form->get('affiche')->getData(), $evenement);
            $entityManager->persist($evenement);
            $entityManager->flush();

            // Confirmation affichée dans la langue courante
            $this->addFlash('success', $this->translator->trans('flash.evenement.cree', domain: 'admin'));

            return $this->redirectToRoute('app_admin_evenement_index', [], Response::HTTP_SEE_OTHER);
        }

        // Formulaire envoyé mais invalide, on prévient l'admin
        if ($form->isSubmitted()) {
            $this->addFlash('error', $this->translator->trans('flash.evenement.echec', domain: 'admin'));
        }

        return $this->render('admin/evenement/new.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_evenement_show', methods: ['GET'])]
    public function show(Evenement $evenement): Response
    {
        return $this->render('admin/evenement/show.html.twig', [
            'evenement' => $evenement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_evenement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Evenement $evenement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->enregistrerAffiche($form->get('affiche')->getData(), $evenement);
            $entityManager->flush();

            // Confirmation affichée dans la langue courante
            $this->addFlash('success', $this->translator->trans('flash.evenement.modifie', domain: 'admin'));

            return $this->redirectToRoute('app_admin_evenement_index', [], Response::HTTP_SEE_OTHER);
        }

        // Formulaire envoyé mais invalide, on prévient l'admin
        if ($form->isSubmitted()) {
            $this->addFlash('error', $this->translator->trans('flash.evenement.echec', domain: 'admin'));
        }

        return $this->render('admin/evenement/edit.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_evenement_delete', methods: ['POST'])]
    public function delete(Request $request, Evenement $evenement, EntityManagerInterface $entityManager): Response
    {
        // Le jeton CSRF protège contre une suppression déclenchée depuis un autre site
        if (!$this->isCsrfTokenValid('delete'.$evenement->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('error', $this->translator->trans('flash.evenement.token_invalide', domain: 'admin'));

            return $this->redirectToRoute('app_admin_evenement_index', [], Response::HTTP_SEE_OTHER);
        }

        // Un événement déjà réservé ne peut pas être supprimé sans casser les réservations liées
        if (!$evenement->getReservations()->isEmpty()) {
            $this->addFlash('error', $this->translator->trans('flash.evenement.suppression_impossible', domain: 'admin'));

            return $this->redirectToRoute('app_admin_evenement_index', [], Response::HTTP_SEE_OTHER);
        }

        $entityManager->remove($evenement);
        $entityManager->flush();

        $this->addFlash('success', $this->translator->trans('flash.evenement.supprime', domain: 'admin'));

        return $this->redirectToRoute('app_admin_evenement_index', [], Response::HTTP_SEE_OTHER);
    }
    private function enregistrerAffiche(?UploadedFile $fichier, Evenement $evenement): void
    {
        // Aucun fichier envoyé, on garde l'affiche actuelle
        if ($fichier === null) {
            return;
        }

        // Nom nettoyé plus identifiant unique pour éviter les collisions et les caractères dangereux
        $nomOriginal = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
        $nouveauNom = $this->slugger->slug($nomOriginal).'-'.uniqid().'.'.$fichier->guessExtension();

        try {
            $fichier->move($this->affichesDirectory, $nouveauNom);
        } catch (FileException) {
            $this->addFlash('error', $this->translator->trans('flash.evenement.upload_echec', domain: 'admin'));

            return;
        }

        // Supprime l'ancienne affiche quand elle est remplacée
        $ancienne = $evenement->getAffiche();
        if ($ancienne !== null && is_file($this->affichesDirectory.'/'.$ancienne)) {
            unlink($this->affichesDirectory.'/'.$ancienne);
        }

        $evenement->setAffiche($nouveauNom);
    }
}
