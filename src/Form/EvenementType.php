<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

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
