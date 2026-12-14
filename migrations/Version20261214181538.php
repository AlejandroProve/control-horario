<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214181538 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE centro_trabajo (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(120) NOT NULL, direccion VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE registro_jornada (id INT AUTO_INCREMENT NOT NULL, entrada DATETIME NOT NULL, salida DATETIME DEFAULT NULL, notas LONGTEXT DEFAULT NULL, empleado_id INT NOT NULL, centro_id INT NOT NULL, INDEX IDX_B9439816952BE730 (empleado_id), INDEX IDX_B9439816298137A7 (centro_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE registro_jornada ADD CONSTRAINT FK_B9439816952BE730 FOREIGN KEY (empleado_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE registro_jornada ADD CONSTRAINT FK_B9439816298137A7 FOREIGN KEY (centro_id) REFERENCES centro_trabajo (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE registro_jornada DROP FOREIGN KEY FK_B9439816952BE730');
        $this->addSql('ALTER TABLE registro_jornada DROP FOREIGN KEY FK_B9439816298137A7');
        $this->addSql('DROP TABLE centro_trabajo');
        $this->addSql('DROP TABLE registro_jornada');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
