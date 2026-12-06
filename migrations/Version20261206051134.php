<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261206051134 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adresse (id INT AUTO_INCREMENT NOT NULL, rue VARCHAR(255) NOT NULL, code_postal VARCHAR(10) NOT NULL, ville VARCHAR(100) NOT NULL, pays VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE auteur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, slug VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_55AB140989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE bookmark_mot_cle (bookmark_id INT NOT NULL, mot_cle_id INT NOT NULL, INDEX IDX_C24AB91192741D25 (bookmark_id), INDEX IDX_C24AB911FE94535C (mot_cle_id), PRIMARY KEY (bookmark_id, mot_cle_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE employe (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, adresse_id INT NOT NULL, UNIQUE INDEX UNIQ_F804D3B94DE7DC5C (adresse_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE livre (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, annee_parution INT NOT NULL, nb_pages INT NOT NULL, slug VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, auteur_id INT NOT NULL, UNIQUE INDEX UNIQ_AC634F99989D9B62 (slug), INDEX IDX_AC634F9960BB6FE6 (auteur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE mot_cle (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_AF92D22AA4D60759 (libelle), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE bookmark_mot_cle ADD CONSTRAINT FK_C24AB91192741D25 FOREIGN KEY (bookmark_id) REFERENCES bookmark (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE bookmark_mot_cle ADD CONSTRAINT FK_C24AB911FE94535C FOREIGN KEY (mot_cle_id) REFERENCES mot_cle (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE employe ADD CONSTRAINT FK_F804D3B94DE7DC5C FOREIGN KEY (adresse_id) REFERENCES adresse (id)');
        $this->addSql('ALTER TABLE livre ADD CONSTRAINT FK_AC634F9960BB6FE6 FOREIGN KEY (auteur_id) REFERENCES auteur (id)');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY `FK_CBE5A331F675F31B`');
        $this->addSql('ALTER TABLE bookmark_keyword DROP FOREIGN KEY `FK_374B1A00115D4552`');
        $this->addSql('ALTER TABLE bookmark_keyword DROP FOREIGN KEY `FK_374B1A0092741D25`');
        $this->addSql('ALTER TABLE link_keyword DROP FOREIGN KEY `FK_27F52BCE115D4552`');
        $this->addSql('ALTER TABLE link_keyword DROP FOREIGN KEY `FK_27F52BCEADA40271`');
        $this->addSql('DROP TABLE author');
        $this->addSql('DROP TABLE book');
        $this->addSql('DROP TABLE bookmark_keyword');
        $this->addSql('DROP TABLE keyword');
        $this->addSql('DROP TABLE link');
        $this->addSql('DROP TABLE link_keyword');
        $this->addSql('ALTER TABLE caillou ADD titre VARCHAR(100) NOT NULL, DROP image, CHANGE description description LONGTEXT NOT NULL, CHANGE categorie categorie VARCHAR(20) NOT NULL, CHANGE nom photo VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE author (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE book (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, author_id INT DEFAULT NULL, INDEX IDX_CBE5A331F675F31B (author_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE bookmark_keyword (bookmark_id INT NOT NULL, keyword_id INT NOT NULL, INDEX IDX_374B1A00115D4552 (keyword_id), INDEX IDX_374B1A0092741D25 (bookmark_id), PRIMARY KEY (bookmark_id, keyword_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE keyword (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE link (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE link_keyword (link_id INT NOT NULL, keyword_id INT NOT NULL, INDEX IDX_27F52BCE115D4552 (keyword_id), INDEX IDX_27F52BCEADA40271 (link_id), PRIMARY KEY (link_id, keyword_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT `FK_CBE5A331F675F31B` FOREIGN KEY (author_id) REFERENCES author (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE bookmark_keyword ADD CONSTRAINT `FK_374B1A00115D4552` FOREIGN KEY (keyword_id) REFERENCES keyword (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE bookmark_keyword ADD CONSTRAINT `FK_374B1A0092741D25` FOREIGN KEY (bookmark_id) REFERENCES bookmark (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE link_keyword ADD CONSTRAINT `FK_27F52BCE115D4552` FOREIGN KEY (keyword_id) REFERENCES keyword (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE link_keyword ADD CONSTRAINT `FK_27F52BCEADA40271` FOREIGN KEY (link_id) REFERENCES link (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE bookmark_mot_cle DROP FOREIGN KEY FK_C24AB91192741D25');
        $this->addSql('ALTER TABLE bookmark_mot_cle DROP FOREIGN KEY FK_C24AB911FE94535C');
        $this->addSql('ALTER TABLE employe DROP FOREIGN KEY FK_F804D3B94DE7DC5C');
        $this->addSql('ALTER TABLE livre DROP FOREIGN KEY FK_AC634F9960BB6FE6');
        $this->addSql('DROP TABLE adresse');
        $this->addSql('DROP TABLE auteur');
        $this->addSql('DROP TABLE bookmark_mot_cle');
        $this->addSql('DROP TABLE employe');
        $this->addSql('DROP TABLE livre');
        $this->addSql('DROP TABLE mot_cle');
        $this->addSql('ALTER TABLE caillou ADD image VARCHAR(255) DEFAULT NULL, DROP titre, CHANGE categorie categorie VARCHAR(255) DEFAULT NULL, CHANGE description description LONGTEXT DEFAULT NULL, CHANGE photo nom VARCHAR(255) NOT NULL');
    }
}
