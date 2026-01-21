<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration initiale : création des tables book, category et book_category
 */
final class Version20260121172642 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des tables book, category et de la table de liaison book_category';
    }

    public function up(Schema $schema): void
    {
        // Table category
        $this->addSql('CREATE TABLE category (
            id SERIAL PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            description TEXT DEFAULT NULL
        )');

        // Table book
        $this->addSql('CREATE TABLE book (
            id SERIAL PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            author VARCHAR(255) NOT NULL,
            isbn VARCHAR(20) DEFAULT NULL UNIQUE,
            publication_date DATE DEFAULT NULL,
            description TEXT DEFAULT NULL,
            status VARCHAR(20) NOT NULL DEFAULT \'a_lire\',
            rating INT DEFAULT NULL CHECK (rating >= 1 AND rating <= 5),
            review TEXT DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )');

        // Table de liaison book_category (relation ManyToMany)
        $this->addSql('CREATE TABLE book_category (
            book_id INT NOT NULL,
            category_id INT NOT NULL,
            PRIMARY KEY (book_id, category_id),
            CONSTRAINT fk_book_category_book FOREIGN KEY (book_id) REFERENCES book (id) ON DELETE CASCADE,
            CONSTRAINT fk_book_category_category FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE CASCADE
        )');

        // Index pour améliorer les performances des requêtes
        $this->addSql('CREATE INDEX idx_book_status ON book (status)');
        $this->addSql('CREATE INDEX idx_book_created_at ON book (created_at)');
        $this->addSql('CREATE INDEX idx_book_category_book ON book_category (book_id)');
        $this->addSql('CREATE INDEX idx_book_category_category ON book_category (category_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS book_category');
        $this->addSql('DROP TABLE IF EXISTS book');
        $this->addSql('DROP TABLE IF EXISTS category');
    }
}
