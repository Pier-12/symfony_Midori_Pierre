<?php

namespace App\Controller\Admin;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/admin/categorie')]
// Double protection en plus de access_control, au cas où le préfixe d'URL changerait
#[IsGranted('ROLE_ADMIN')]
final class CategorieController extends AbstractController
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    #[Route(name: 'app_admin_categorie_index', methods: ['GET'])]
    public function index(CategorieRepository $categorieRepository): Response
    {
        return $this->render('admin/categorie/index.html.twig', [
            'categories' => $categorieRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($categorie);
            $entityManager->flush();

            // Confirmation affichée dans la langue courante
            $this->addFlash('success', $this->translator->trans('flash.categorie.creee', domain: 'admin'));

            return $this->redirectToRoute('app_admin_categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        // Formulaire envoyé mais invalide, on prévient l'admin
        if ($form->isSubmitted()) {
            $this->addFlash('error', $this->translator->trans('flash.categorie.echec', domain: 'admin'));
        }

        return $this->render('admin/categorie/new.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_categorie_show', methods: ['GET'])]
    public function show(Categorie $categorie): Response
    {
        return $this->render('admin/categorie/show.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Categorie $categorie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            // Confirmation affichée dans la langue courante
            $this->addFlash('success', $this->translator->trans('flash.categorie.modifiee', domain: 'admin'));

            return $this->redirectToRoute('app_admin_categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        // Formulaire envoyé mais invalide, on prévient l'admin
        if ($form->isSubmitted()) {
            $this->addFlash('error', $this->translator->trans('flash.categorie.echec', domain: 'admin'));
        }

        return $this->render('admin/categorie/edit.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_categorie_delete', methods: ['POST'])]
    public function delete(Request $request, Categorie $categorie, EntityManagerInterface $entityManager): Response
    {
        // Le jeton CSRF protège contre une suppression déclenchée depuis un autre site
        if (!$this->isCsrfTokenValid('delete'.$categorie->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('error', $this->translator->trans('flash.categorie.token_invalide', domain: 'admin'));

            return $this->redirectToRoute('app_admin_categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        // Une catégorie liée à des événements ne peut pas être supprimée sans casser la clé étrangère
        if (!$categorie->getEvenements()->isEmpty()) {
            $this->addFlash('error', $this->translator->trans('flash.categorie.suppression_impossible', domain: 'admin'));

            return $this->redirectToRoute('app_admin_categorie_index', [], Response::HTTP_SEE_OTHER);
        }

        $entityManager->remove($categorie);
        $entityManager->flush();

        $this->addFlash('success', $this->translator->trans('flash.categorie.supprimee', domain: 'admin'));

        return $this->redirectToRoute('app_admin_categorie_index', [], Response::HTTP_SEE_OTHER);
    }
}