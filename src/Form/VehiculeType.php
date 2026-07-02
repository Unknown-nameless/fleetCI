<?php

namespace App\Form;

use App\Entity\Modele;
use App\Entity\Vehicule;
use App\Enum\VehiculeStatut;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VehiculeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('immatriculation', TextType::class, [
                'label' => 'Immatriculation',
            ])

            ->add('modele', EntityType::class, [
                'class' => Modele::class,
                'choice_label' => fn (Modele $modele) =>
                    $modele->getMarque()->getNom().' - '.$modele->getNom(),
                'placeholder' => '-- Sélectionner un modèle --',
                'label' => 'Modèle',
            ])

            ->add('numeroChassis', TextType::class, [
                'label' => 'N° Châssis',
            ])

            ->add('numeroMoteur', TextType::class, [
                'required' => false,
                'label' => 'N° Moteur',
            ])

            ->add('couleur', TextType::class)

            ->add('kilometrage', IntegerType::class)

            ->add('dateAcquisition', DateType::class, [
                'widget' => 'single_text',
            ])

            ->add('prixAchat', MoneyType::class, [
                'currency' => 'XOF',
            ])

            ->add('tarifJour', MoneyType::class, [
                'currency' => 'XOF',
                'label' => 'Tarif / Jour',
            ])

            ->add('tarifSemaine', MoneyType::class, [
                'currency' => 'XOF',
                'label' => 'Tarif / Semaine',
            ])

            ->add('tarifMois', MoneyType::class, [
                'currency' => 'XOF',
                'label' => 'Tarif / Mois',
            ])

            ->add('caution', MoneyType::class, [
                'currency' => 'XOF',
            ])

            ->add('statut', EnumType::class, [
                'class' => VehiculeStatut::class,
            ])

            ->add('photoFile', FileType::class, [
                'required' => false,
                'mapped' => true,
                'label' => 'Photo',
            ])

            ->add('observations', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'rows' => 5,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Vehicule::class,
        ]);
    }
}
