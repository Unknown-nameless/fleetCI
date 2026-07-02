<?php

namespace App\Form;

use App\Entity\Marque;
use App\Entity\Modele;
use App\Enum\BoiteVitesse;
use App\Enum\Carburant;
use App\Enum\CategorieVehicule;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\NumberType;

class ModeleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            ->add('marque', EntityType::class, [
                'class' => Marque::class,
                'choice_label' => 'nom',
                'placeholder' => '-- Sélectionner --',
            ])

            ->add('nom')

            ->add('categorie', EnumType::class, [
                'class' => CategorieVehicule::class,
            ])

            ->add('nombrePlaces', IntegerType::class)

            ->add('carburant', EnumType::class, [
                'class' => Carburant::class,
            ])

            ->add('boiteVitesse', EnumType::class, [
                'class' => BoiteVitesse::class,
            ])


            ->add('capaciteReservoir', NumberType::class, [
                    'scale' => 2,
                    'required' => false,
                ])

            ->add('consommationMoyenne', NumberType::class, [
                'scale' => 2,
                'required' => false,
            ])

            ->add('chargeUtile', NumberType::class, [
                'scale' => 2,
                'required' => false,
            ])

            ->add('poids', NumberType::class, [
                'scale' => 2,
                'required' => false,
            ])

            ->add('description', TextareaType::class, [
                'required' => false,
            ])

            ->add('actif', CheckboxType::class, [
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Modele::class,
        ]);
    }
}
