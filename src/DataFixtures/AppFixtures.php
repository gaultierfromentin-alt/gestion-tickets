<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Etat;
use App\Entity\Responsable;
use App\Entity\Ticket;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [];
        foreach (['Incident', 'Panne', 'Evolution', 'Anomalie', 'Information'] as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $categories[$nom] = $categorie;
            $manager->persist($categorie);
        }

        $etats = [];
        foreach (['Nouveau', 'Ouvert', 'Résolu', 'Fermé'] as $nom) {
            $etat = new Etat();
            $etat->setNom($nom);
            $etat->setCode(match ($nom) {
                'Nouveau' => 'nouveau',
                'Fermé' => 'ferme',
                default => null,
            });
            $etats[$nom] = $etat;
            $manager->persist($etat);
        }

        $responsable = new Responsable();
        $responsable->setNom('Camille Martin');
        $manager->persist($responsable);

        $ticket = new Ticket();
        $ticket->setAuteur('client1@example.test');
        $ticket->setDescription('Le bouton de connexion ne répond plus depuis ce matin.');
        $ticket->setCategorie($categories['Panne']);
        $ticket->setEtat($etats['Nouveau']);
        $ticket->setDateOuverture(new \DateTimeImmutable('-1 day'));
        $manager->persist($ticket);

        $ticket = new Ticket();
        $ticket->setAuteur('client2@example.test');
        $ticket->setDescription('Le client souhaite ajouter un filtre à son tableau de bord.');
        $ticket->setCategorie($categories['Evolution']);
        $ticket->setEtat($etats['Ouvert']);
        $ticket->setResponsable($responsable);
        $ticket->setDateOuverture(new \DateTimeImmutable('-2 days'));
        $manager->persist($ticket);

        $manager->flush();
    }
}