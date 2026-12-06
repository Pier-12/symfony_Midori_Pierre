<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class TraductionController extends AbstractController
{
    // Seules les langues fr et en sont acceptées dans l'URL
    #[Route('/change-langue/{_locale}', name: 'app_change_langue', requirements: ['_locale' => 'fr|en'])]
    public function changerLangue(Request $request, string $_locale): RedirectResponse
    {
        // Mémorise la langue choisie en session pour les pages suivantes
        $request->getSession()->set('_locale', $_locale);
        // Applique aussi la langue à la requête en cours
        $request->setLocale($_locale);

        // Revient sur la page précédente, ou sur l'accueil sans référent
        return $this->redirect($request->headers->get('referer') ?? '/');
    }
}
