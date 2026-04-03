<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403040643 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE asistencia (id INT AUTO_INCREMENT NOT NULL, fecha DATE NOT NULL, hora_entrada TIME NOT NULL, hora_salida TIME DEFAULT NULL, cliente_id INT NOT NULL, INDEX IDX_D8264A8DDE734E51 (cliente_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE cliente (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, apellido VARCHAR(100) NOT NULL, cedula VARCHAR(20) NOT NULL, correo VARCHAR(150) DEFAULT NULL, telefono VARCHAR(20) DEFAULT NULL, fecha_registro DATE NOT NULL, estado SMALLINT NOT NULL, qr_codigo VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_F41C9B257BF39BE0 (cedula), UNIQUE INDEX UNIQ_F41C9B25ABC840B1 (qr_codigo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE asistencia ADD CONSTRAINT FK_D8264A8DDE734E51 FOREIGN KEY (cliente_id) REFERENCES cliente (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE asistencia DROP FOREIGN KEY FK_D8264A8DDE734E51');
        $this->addSql('DROP TABLE asistencia');
        $this->addSql('DROP TABLE cliente');
    }
}
