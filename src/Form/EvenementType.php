<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class EvenementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', null, ['label' => 'evenement.titre'])
            ->add('description', null, ['label' => 'evenement.description'])
            ->add('dateEvenement', null, [
                'widget' => 'single_text',
                'label' => 'evenement.date',
            ])
            ->add('lieu', null, ['label' => 'evenement.lieu'])
            ->add('nombrePlaces', null, ['label' => 'evenement.places'])
            ->add('prix', null, ['label' => 'evenement.prix'])
            // Champ non lié à l'entité, le contrôleur range le fichier et stocke son nom
            ->add('affiche', FileType::class, [
                'label' => 'evenement.affiche',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    // Poids et type contrôlés côté serveur, pas seulement par le navigateur
                    new File(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        maxSizeMessage: 'evenement.affiche.too_big',
                        mimeTypesMessage: 'evenement.affiche.type',
                    ),
                ],
            ])
            // Le nom de la catégorie est affiché à la place de son id
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'label' => 'evenement.categorie',
                'placeholder' => 'evenement.categorie_placeholder',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evenement::class,
            'translation_domain' => 'admin',
        ]);
    }
}
