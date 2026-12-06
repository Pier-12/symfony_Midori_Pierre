<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class LocaleSubscriber implements EventSubscriberInterface
{
    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        // Évite de démarrer une session pour un visiteur qui n'en a pas
        if (!$request->hasPreviousSession()) {
            return;
        }

        // Langue choisie avec les liens FR et EN, enregistrée par TraductionController
        $locale = $request->getSession()->get('_locale');

        if ($locale) {
            $request->setLocale($locale);
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            // Priorité 20 pour poser la langue avant le routeur et le traducteur
            KernelEvents::REQUEST => [['onKernelRequest', 20]],
        ];
    }
}
