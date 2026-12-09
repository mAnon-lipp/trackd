<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209101921 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename review relations to conventional foreign-key columns and add album archiving.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE album ADD deleted_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY `FK_794381C69D86650F`');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY `FK_794381C69FCD471`');
        $this->addSql('DROP INDEX IDX_794381C69D86650F ON review');
        $this->addSql('DROP INDEX IDX_794381C69FCD471 ON review');
        $this->addSql('ALTER TABLE review CHANGE user_id_id user_id INT NOT NULL, CHANGE album_id_id album_id INT NOT NULL');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C6A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C61137ABCF FOREIGN KEY (album_id) REFERENCES album (id) ON DELETE RESTRICT');
        $this->addSql('CREATE INDEX IDX_794381C6A76ED395 ON review (user_id)');
        $this->addSql('CREATE INDEX IDX_794381C61137ABCF ON review (album_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE album DROP deleted_at');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C6A76ED395');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C61137ABCF');
        $this->addSql('DROP INDEX IDX_794381C6A76ED395 ON review');
        $this->addSql('DROP INDEX IDX_794381C61137ABCF ON review');
        $this->addSql('ALTER TABLE review CHANGE user_id user_id_id INT NOT NULL, CHANGE album_id album_id_id INT NOT NULL');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT `FK_794381C69D86650F` FOREIGN KEY (user_id_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT `FK_794381C69FCD471` FOREIGN KEY (album_id_id) REFERENCES album (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_794381C69D86650F ON review (user_id_id)');
        $this->addSql('CREATE INDEX IDX_794381C69FCD471 ON review (album_id_id)');
    }
}
