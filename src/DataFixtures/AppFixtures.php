<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Etat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $nomsCategories = ['Incident', 'Panne', 'Evolution', 'Anomalie', 'Information'];

        foreach ($nomsCategories as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
        }

        $nomsEtats = ['Nouveau', 'Ouvert', 'Résolu', 'Fermé'];

        foreach ($nomsEtats as $nom) {
            $etat = new Etat();
            $etat->setNom($nom);
            $manager->persist($etat);
        }

        $manager->flush();
    }
}