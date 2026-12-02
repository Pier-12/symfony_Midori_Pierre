<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class TraductionController extends AbstractController
{
    #[Route('/change-langue/{_locale}', name: 'app_change_langue', requirements: ['_locale' => 'fr|en'])]
    public function changerLangue(Request $request, string $_locale): RedirectResponse
    {
        $request->getSession()->set('_locale', $_locale);
        $request->setLocale($_locale);

        return $this->redirect($request->headers->get('referer') ?? '/');
    }
}
