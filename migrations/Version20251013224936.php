<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251013224936 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorias (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(255) NOT NULL, descripcion LONGTEXT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE favoritos (id INT AUTO_INCREMENT NOT NULL, usuario_id INT NOT NULL, libro_id INT NOT NULL, fecha_favorito DATE NOT NULL, INDEX IDX_1E86887FDB38439E (usuario_id), INDEX IDX_1E86887FC0238522 (libro_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE historial (id INT AUTO_INCREMENT NOT NULL, usuario_id INT NOT NULL, libro_id INT NOT NULL, fecha_historial DATE NOT NULL, INDEX IDX_26950652DB38439E (usuario_id), INDEX IDX_26950652C0238522 (libro_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE libro (id INT AUTO_INCREMENT NOT NULL, categoria_id INT NOT NULL, titulo VARCHAR(255) NOT NULL, autor VARCHAR(255) NOT NULL, editorial VARCHAR(255) DEFAULT NULL, anyo_publicacion VARCHAR(4) NOT NULL, descripcion VARCHAR(255) DEFAULT NULL, imagen LONGTEXT DEFAULT NULL, isbn VARCHAR(13) NOT NULL, num_paginas INT NOT NULL, idioma VARCHAR(50) DEFAULT NULL, precio NUMERIC(10, 2) NOT NULL, UNIQUE INDEX UNIQ_5799AD2BCC1CF4E6 (isbn), INDEX IDX_5799AD2B3397707A (categoria_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reserva (id INT AUTO_INCREMENT NOT NULL, usuario_id INT NOT NULL, fecha_reserva DATE NOT NULL, hora_reserva VARCHAR(8) DEFAULT NULL, estado ENUM(\'pendiente\', \'confirmada\', \'cancelada\'), INDEX IDX_188D2E3BDB38439E (usuario_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reservas_libros (reserva_id INT NOT NULL, libro_id INT NOT NULL, INDEX IDX_21DC08AED67139E8 (reserva_id), INDEX IDX_21DC08AEC0238522 (libro_id), PRIMARY KEY(reserva_id, libro_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE usuarios (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(255) NOT NULL, apellidos VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, fecha_nacimiento DATE NOT NULL, telefono VARCHAR(9) NOT NULL, password VARCHAR(255) NOT NULL, rol VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_EF687F2E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE valoraciones (id INT AUTO_INCREMENT NOT NULL, usuario_id INT NOT NULL, libro_id INT NOT NULL, fecha DATE NOT NULL, puntuacion INT NOT NULL, comentarios LONGTEXT NOT NULL, INDEX IDX_40850667DB38439E (usuario_id), INDEX IDX_40850667C0238522 (libro_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE favoritos ADD CONSTRAINT FK_1E86887FDB38439E FOREIGN KEY (usuario_id) REFERENCES usuarios (id)');
        $this->addSql('ALTER TABLE favoritos ADD CONSTRAINT FK_1E86887FC0238522 FOREIGN KEY (libro_id) REFERENCES libro (id)');
        $this->addSql('ALTER TABLE historial ADD CONSTRAINT FK_26950652DB38439E FOREIGN KEY (usuario_id) REFERENCES usuarios (id)');
        $this->addSql('ALTER TABLE historial ADD CONSTRAINT FK_26950652C0238522 FOREIGN KEY (libro_id) REFERENCES libro (id)');
        $this->addSql('ALTER TABLE libro ADD CONSTRAINT FK_5799AD2B3397707A FOREIGN KEY (categoria_id) REFERENCES categorias (id)');
        $this->addSql('ALTER TABLE reserva ADD CONSTRAINT FK_188D2E3BDB38439E FOREIGN KEY (usuario_id) REFERENCES usuarios (id)');
        $this->addSql('ALTER TABLE reservas_libros ADD CONSTRAINT FK_21DC08AED67139E8 FOREIGN KEY (reserva_id) REFERENCES reserva (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reservas_libros ADD CONSTRAINT FK_21DC08AEC0238522 FOREIGN KEY (libro_id) REFERENCES libro (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE valoraciones ADD CONSTRAINT FK_40850667DB38439E FOREIGN KEY (usuario_id) REFERENCES usuarios (id)');
        $this->addSql('ALTER TABLE valoraciones ADD CONSTRAINT FK_40850667C0238522 FOREIGN KEY (libro_id) REFERENCES libro (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE favoritos DROP FOREIGN KEY FK_1E86887FDB38439E');
        $this->addSql('ALTER TABLE favoritos DROP FOREIGN KEY FK_1E86887FC0238522');
        $this->addSql('ALTER TABLE historial DROP FOREIGN KEY FK_26950652DB38439E');
        $this->addSql('ALTER TABLE historial DROP FOREIGN KEY FK_26950652C0238522');
        $this->addSql('ALTER TABLE libro DROP FOREIGN KEY FK_5799AD2B3397707A');
        $this->addSql('ALTER TABLE reserva DROP FOREIGN KEY FK_188D2E3BDB38439E');
        $this->addSql('ALTER TABLE reservas_libros DROP FOREIGN KEY FK_21DC08AED67139E8');
        $this->addSql('ALTER TABLE reservas_libros DROP FOREIGN KEY FK_21DC08AEC0238522');
        $this->addSql('ALTER TABLE valoraciones DROP FOREIGN KEY FK_40850667DB38439E');
        $this->addSql('ALTER TABLE valoraciones DROP FOREIGN KEY FK_40850667C0238522');
        $this->addSql('DROP TABLE categorias');
        $this->addSql('DROP TABLE favoritos');
        $this->addSql('DROP TABLE historial');
        $this->addSql('DROP TABLE libro');
        $this->addSql('DROP TABLE reserva');
        $this->addSql('DROP TABLE reservas_libros');
        $this->addSql('DROP TABLE usuarios');
        $this->addSql('DROP TABLE valoraciones');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
