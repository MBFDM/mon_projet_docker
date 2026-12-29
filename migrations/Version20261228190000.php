<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261228190000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table coeur';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE coeur (id INT AUTO_INCREMENT NOT NULL, date_envoi DATETIME NOT NULL, emetteur_id INT NOT NULL, destinataire_id INT NOT NULL, UNIQUE INDEX coeur_unique (emetteur_id, destinataire_id), INDEX IDX_D9AA89BD79E92E8C (emetteur_id), INDEX IDX_D9AA89BDA4F84F6E (destinataire_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE coeur ADD CONSTRAINT FK_D9AA89BD79E92E8C FOREIGN KEY (emetteur_id) REFERENCES profil (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE coeur ADD CONSTRAINT FK_D9AA89BDA4F84F6E FOREIGN KEY (destinataire_id) REFERENCES profil (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE coeur');
    }
}
