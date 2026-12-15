<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215135454 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les codes internes des états Nouveau et Fermé.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE etat ADD code VARCHAR(30) DEFAULT NULL');

        $this->addSql(
            'UPDATE etat SET code = :code WHERE nom = :nom ORDER BY id ASC LIMIT 1',
            ['code' => 'nouveau', 'nom' => 'Nouveau'],
        );

        $this->addSql(
            'UPDATE etat SET code = :code WHERE nom = :nom ORDER BY id ASC LIMIT 1',
            ['code' => 'ferme', 'nom' => 'Fermé'],
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE etat DROP code');
    }
}