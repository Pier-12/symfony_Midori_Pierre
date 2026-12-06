<?php

namespace App\EventListener;

use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

// Réagit à la suppression d'un Evenement, sans toucher au contrôleur
#[AsEntityListener(event: Events::postRemove, entity: Evenement::class)]
class EvenementAfficheListener
{
    public function __construct(
        // Même dossier que celui de l'upload, défini dans services.yaml
        #[Autowire('%affiches_directory%')] private string $affichesDirectory,
    ) {
    }

    public function postRemove(Evenement $evenement, PostRemoveEventArgs $event): void
    {
        $affiche = $evenement->getAffiche();

        // Événement sans affiche, rien à supprimer
        if ($affiche === null) {
            return;
        }

        $chemin = $this->affichesDirectory.'/'.$affiche;

        // Le fichier a pu être effacé à la main, on vérifie avant de le supprimer
        if (is_file($chemin)) {
            unlink($chemin);
        }
    }
}