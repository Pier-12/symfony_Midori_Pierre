<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\EvenementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

    class AccueilController extends AbstractController
    {
        #[Route('/', name: 'app_accueil')]
        public function index(
            Request $request,
            EvenementRepository $evenementRepository,
            CategorieRepository $categorieRepository,
        ): Response {
            $categorieId = $request->query->get('categorie');

            $categorie = null;

            if ($categorieId) {
                $categorie = $categorieRepository->find($categorieId);
            }

        $evenements = $evenementRepository->findEvenementsAvenir($categorie);

        $categories = $categorieRepository->findAll();

        return $this->render('accueil/index.html.twig', [
            'evenements' => $evenements,
            'categories' => $categories,
            'categorieSelectionnee' => $categorie,
        ]);

    }

     // Route temporaire pour tester la page 403
    //#[Route('/test-403', name: 'test_403')]
    //public function test403(): Response
    //{
        //throw $this->createAccessDeniedException();
    //} 
}
?>