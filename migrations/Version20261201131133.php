<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201131133 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE compra (id INT AUTO_INCREMENT NOT NULL, precio DOUBLE PRECISION NOT NULL, vendedor VARCHAR(100) NOT NULL, coche_id INT NOT NULL, INDEX IDX_9EC131FFF4621E56 (coche_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE venta (id INT AUTO_INCREMENT NOT NULL, precio DOUBLE PRECISION NOT NULL, comprador VARCHAR(255) NOT NULL, fecha_venta DATE NOT NULL, coche_id INT NOT NULL, INDEX IDX_8FE7EE55F4621E56 (coche_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE compra ADD CONSTRAINT FK_9EC131FFF4621E56 FOREIGN KEY (coche_id) REFERENCES coche (id)');
        $this->addSql('ALTER TABLE venta ADD CONSTRAINT FK_8FE7EE55F4621E56 FOREIGN KEY (coche_id) REFERENCES coche (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE compra DROP FOREIGN KEY FK_9EC131FFF4621E56');
        $this->addSql('ALTER TABLE venta DROP FOREIGN KEY FK_8FE7EE55F4621E56');
        $this->addSql('DROP TABLE compra');
        $this->addSql('DROP TABLE venta');
    }
}
