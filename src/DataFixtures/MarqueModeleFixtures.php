<?php

namespace App\DataFixtures;

use App\Entity\Marque;
use App\Entity\Modele;
use App\Enum\BoiteVitesse;
use App\Enum\Carburant;
use App\Enum\CategorieVehicule;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MarqueModeleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        /*
        |--------------------------------------------------------------------------
        | TOYOTA
        |--------------------------------------------------------------------------
        */

        $toyota = new Marque();
        $toyota->setNom('Toyota');
        $manager->persist($toyota);

        $this->addModele(
            $manager,
            $toyota,
            'Corolla',
            CategorieVehicule::BERLINE,
            5,
            Carburant::ESSENCE,
            BoiteVitesse::AUTOMATIQUE,
            50,
            6.5
        );

        $this->addModele(
            $manager,
            $toyota,
            'Camry',
            CategorieVehicule::BERLINE,
            5,
            Carburant::ESSENCE,
            BoiteVitesse::AUTOMATIQUE,
            60,
            7.2
        );

        $this->addModele(
            $manager,
            $toyota,
            'Yaris',
            CategorieVehicule::BERLINE,
            5,
            Carburant::ESSENCE,
            BoiteVitesse::AUTOMATIQUE,
            42,
            5.4
        );

        $this->addModele(
            $manager,
            $toyota,
            'Hilux',
            CategorieVehicule::PICKUP,
            5,
            Carburant::DIESEL,
            BoiteVitesse::MANUELLE,
            80,
            8.5,
            1200
        );

        $this->addModele(
            $manager,
            $toyota,
            'Land Cruiser',
            CategorieVehicule::SUV,
            7,
            Carburant::DIESEL,
            BoiteVitesse::AUTOMATIQUE,
            90,
            10.8
        );

        $this->addModele(
            $manager,
            $toyota,
            'Prado',
            CategorieVehicule::SUV,
            7,
            Carburant::DIESEL,
            BoiteVitesse::AUTOMATIQUE,
            87,
            9.8
        );

        $this->addModele(
            $manager,
            $toyota,
            'RAV4',
            CategorieVehicule::SUV,
            5,
            Carburant::ESSENCE,
            BoiteVitesse::AUTOMATIQUE,
            55,
            7
        );

        $this->addModele(
            $manager,
            $toyota,
            'Fortuner',
            CategorieVehicule::SUV,
            7,
            Carburant::DIESEL,
            BoiteVitesse::AUTOMATIQUE,
            80,
            8.8
        );

        $this->addModele(
            $manager,
            $toyota,
            'Hiace',
            CategorieVehicule::MINIBUS,
            15,
            Carburant::DIESEL,
            BoiteVitesse::MANUELLE,
            70,
            10,
            1500
        );

        /*
        |--------------------------------------------------------------------------
        | HYUNDAI
        |--------------------------------------------------------------------------
        */

        $hyundai = new Marque();
        $hyundai->setNom('Hyundai');
        $manager->persist($hyundai);

        $this->addModele(
            $manager,
            $hyundai,
            'Accent',
            CategorieVehicule::BERLINE,
            5,
            Carburant::ESSENCE,
            BoiteVitesse::AUTOMATIQUE,
            45,
            6
        );

        $this->addModele(
            $manager,
            $hyundai,
            'Elantra',
            CategorieVehicule::BERLINE,
            5,
            Carburant::ESSENCE,
            BoiteVitesse::AUTOMATIQUE,
            50,
            6.7
        );

        $this->addModele(
            $manager,
            $hyundai,
            'Tucson',
            CategorieVehicule::SUV,
            5,
            Carburant::ESSENCE,
            BoiteVitesse::AUTOMATIQUE,
            62,
            7.4
        );

        $this->addModele(
            $manager,
            $hyundai,
            'Santa Fe',
            CategorieVehicule::SUV,
            7,
            Carburant::DIESEL,
            BoiteVitesse::AUTOMATIQUE,
            71,
            8.2
        );

        $this->addModele(
            $manager,
            $hyundai,
            'H100',
            CategorieVehicule::FOURGON,
            3,
            Carburant::DIESEL,
            BoiteVitesse::MANUELLE,
            65,
            9.5,
            1300
        );

        /*
|--------------------------------------------------------------------------
| KIA
|--------------------------------------------------------------------------
*/

        $kia = new Marque();
        $kia->setNom('Kia');
        $manager->persist($kia);

        $this->addModele($manager, $kia, 'Picanto', CategorieVehicule::BERLINE, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 35, 5.1);
        $this->addModele($manager, $kia, 'Rio', CategorieVehicule::BERLINE, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 45, 6.2);
        $this->addModele($manager, $kia, 'Cerato', CategorieVehicule::BERLINE, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 50, 6.8);
        $this->addModele($manager, $kia, 'Sportage', CategorieVehicule::SUV, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 62, 7.6);
        $this->addModele($manager, $kia, 'Sorento', CategorieVehicule::SUV, 7, Carburant::DIESEL, BoiteVitesse::AUTOMATIQUE, 71, 8.5);
        $this->addModele($manager, $kia, 'Carnival', CategorieVehicule::MINIBUS, 11, Carburant::DIESEL, BoiteVitesse::AUTOMATIQUE, 80, 9.2);


        /*
        |--------------------------------------------------------------------------
        | NISSAN
        |--------------------------------------------------------------------------
        */

        $nissan = new Marque();
        $nissan->setNom('Nissan');
        $manager->persist($nissan);

        $this->addModele($manager, $nissan, 'Sunny', CategorieVehicule::BERLINE, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 45, 6.1);
        $this->addModele($manager, $nissan, 'Almera', CategorieVehicule::BERLINE, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 41, 5.8);
        $this->addModele($manager, $nissan, 'Qashqai', CategorieVehicule::SUV, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 55, 7.0);
        $this->addModele($manager, $nissan, 'X-Trail', CategorieVehicule::SUV, 7, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 60, 7.5);
        $this->addModele($manager, $nissan, 'Patrol', CategorieVehicule::SUV, 7, Carburant::DIESEL, BoiteVitesse::AUTOMATIQUE, 95, 12);
        $this->addModele($manager, $nissan, 'Navara', CategorieVehicule::PICKUP, 5, Carburant::DIESEL, BoiteVitesse::MANUELLE, 80, 8.7, 1100);


        /*
        |--------------------------------------------------------------------------
        | MERCEDES-BENZ
        |--------------------------------------------------------------------------
        */

        $mercedes = new Marque();
        $mercedes->setNom('Mercedes-Benz');
        $manager->persist($mercedes);

        $this->addModele($manager, $mercedes, 'Classe A', CategorieVehicule::BERLINE, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 50, 6.3);
        $this->addModele($manager, $mercedes, 'Classe C', CategorieVehicule::BERLINE, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 66, 7.1);
        $this->addModele($manager, $mercedes, 'Classe E', CategorieVehicule::BERLINE, 5, Carburant::DIESEL, BoiteVitesse::AUTOMATIQUE, 66, 6.8);
        $this->addModele($manager, $mercedes, 'GLA', CategorieVehicule::SUV, 5, Carburant::ESSENCE, BoiteVitesse::AUTOMATIQUE, 51, 7.2);
        $this->addModele($manager, $mercedes, 'GLE', CategorieVehicule::SUV, 7, Carburant::DIESEL, BoiteVitesse::AUTOMATIQUE, 85, 9.0);
        $this->addModele($manager, $mercedes, 'Sprinter', CategorieVehicule::FOURGON, 3, Carburant::DIESEL, BoiteVitesse::MANUELLE, 75, 10.5, 1800);
        $this->addModele($manager, $mercedes, 'Vito', CategorieVehicule::MINIBUS, 9, Carburant::DIESEL, BoiteVitesse::MANUELLE, 70, 8.9, 1200);

        $manager->flush();
    }

    private function addModele(
        ObjectManager $manager,
        Marque $marque,
        string $nom,
        CategorieVehicule $categorie,
        int $places,
        Carburant $carburant,
        BoiteVitesse $boite,
        float $reservoir,
        float $conso,
        ?float $charge = null,
        ?float $poids = null
    ): void {

        $modele = new Modele();

        $modele->setNom($nom);
        $modele->setMarque($marque);
        $modele->setCategorie($categorie);
        $modele->setNombrePlaces($places);
        $modele->setCarburant($carburant);
        $modele->setBoiteVitesse($boite);
        $modele->setCapaciteReservoir($reservoir);
        $modele->setConsommationMoyenne($conso);
        $modele->setChargeUtile($charge);
        $modele->setPoids($poids);
        $modele->setActif(true);

        $manager->persist($modele);
    }
}

