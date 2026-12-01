<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261125190000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Enregistre le coût unitaire des pièces au moment de leur utilisation.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE consommation_piece ADD cout_unitaire NUMERIC(10, 3) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE consommation_piece DROP cout_unitaire');
    }
}
