<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration v2 – Refonte complète du schéma CESIZen
 * Supprime l'ancien schéma et recrée toutes les tables
 * en concordance avec le MLD validé.
 */
final class Version20240601000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Refonte complète : Role, Bilan/Score/Resultat, Favoris, MiseDeCote, EvenementStressant';
    }

    public function up(Schema $schema): void
    {
        // Suppression des anciennes tables (ordre inverse des FK)
        $this->addSql('DROP TABLE IF EXISTS user_favorite_articles CASCADE');
        $this->addSql('DROP TABLE IF EXISTS stress_assessment CASCADE');
        $this->addSql('DROP TABLE IF EXISTS exercise CASCADE');
        $this->addSql('DROP TABLE IF EXISTS article CASCADE');
        $this->addSql('DROP TABLE IF EXISTS category CASCADE');
        $this->addSql('DROP TABLE IF EXISTS "user" CASCADE');

        // ── Role ────────────────────────────────────────────
        $this->addSql('CREATE TABLE role (
            id      SERIAL PRIMARY KEY,
            libelle VARCHAR(50) NOT NULL,
            CONSTRAINT uq_role_libelle UNIQUE (libelle)
        )');

        // ── Utilisateur ──────────────────────────────────────
        $this->addSql('CREATE TABLE utilisateur (
            id         SERIAL PRIMARY KEY,
            id_role    INT          NOT NULL REFERENCES role(id),
            email      VARCHAR(180) NOT NULL,
            password   VARCHAR(255) NOT NULL,
            prenom     VARCHAR(100) NOT NULL,
            nom        VARCHAR(100) NOT NULL,
            est_actif  BOOLEAN      NOT NULL DEFAULT TRUE,
            created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW(),
            CONSTRAINT uq_utilisateur_email UNIQUE (email)
        )');
        $this->addSql('COMMENT ON COLUMN utilisateur.created_at IS \'(DC2Type:datetime_immutable)\'');

        // ── Categorie ────────────────────────────────────────
        $this->addSql('CREATE TABLE categorie (
            id      SERIAL PRIMARY KEY,
            libelle VARCHAR(100) NOT NULL,
            CONSTRAINT uq_categorie_libelle UNIQUE (libelle)
        )');

        // ── Article ──────────────────────────────────────────
        $this->addSql('CREATE TABLE article (
            id                     SERIAL PRIMARY KEY,
            id_utilisateur_auteur  INT          REFERENCES utilisateur(id) ON DELETE SET NULL,
            id_categorie           INT          REFERENCES categorie(id)   ON DELETE SET NULL,
            titre                  VARCHAR(255) NOT NULL,
            slug                   VARCHAR(255) NOT NULL,
            description            TEXT,
            contenu                TEXT         NOT NULL,
            image_url              VARCHAR(255),
            duree                  INT,
            date_publication       DATE,
            point_reduction        INT          NOT NULL DEFAULT 0,
            is_published           BOOLEAN      NOT NULL DEFAULT FALSE,
            is_featured            BOOLEAN      NOT NULL DEFAULT FALSE,
            created_at             TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW(),
            CONSTRAINT uq_article_slug UNIQUE (slug)
        )');
        $this->addSql('COMMENT ON COLUMN article.created_at IS \'(DC2Type:datetime_immutable)\'');

        // ── Exercice ─────────────────────────────────────────
        $this->addSql('CREATE TABLE exercice (
            id               SERIAL PRIMARY KEY,
            id_categorie     INT          REFERENCES categorie(id) ON DELETE SET NULL,
            titre            VARCHAR(255) NOT NULL,
            slug             VARCHAR(255) NOT NULL,
            description      TEXT,
            instruction      TEXT         NOT NULL,
            type             VARCHAR(50)  NOT NULL DEFAULT \'breathing\',
            difficulte       VARCHAR(50)  NOT NULL DEFAULT \'débutant\',
            image_url        VARCHAR(255),
            duree            INT,
            date_publication DATE,
            point_reduction  INT          NOT NULL DEFAULT 0,
            is_published     BOOLEAN      NOT NULL DEFAULT TRUE,
            created_at       TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW(),
            CONSTRAINT uq_exercice_slug UNIQUE (slug)
        )');
        $this->addSql('COMMENT ON COLUMN exercice.created_at IS \'(DC2Type:datetime_immutable)\'');

        // ── Favoris ──────────────────────────────────────────
        $this->addSql('CREATE TABLE favoris (
            id            SERIAL PRIMARY KEY,
            user_id       INT         NOT NULL REFERENCES utilisateur(id) ON DELETE CASCADE,
            date          TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW(),
            discriminant  VARCHAR(20) NOT NULL
        )');
        $this->addSql('COMMENT ON COLUMN favoris.date IS \'(DC2Type:datetime_immutable)\'');

        $this->addSql('CREATE TABLE articles_favoris (
            id         SERIAL PRIMARY KEY,
            favori_id  INT NOT NULL REFERENCES favoris(id)  ON DELETE CASCADE,
            article_id INT NOT NULL REFERENCES article(id)  ON DELETE CASCADE,
            CONSTRAINT uq_articles_favoris UNIQUE (favori_id, article_id)
        )');

        $this->addSql('CREATE TABLE exercice_favoris (
            id          SERIAL PRIMARY KEY,
            favori_id   INT NOT NULL REFERENCES favoris(id)  ON DELETE CASCADE,
            exercice_id INT NOT NULL REFERENCES exercice(id) ON DELETE CASCADE,
            CONSTRAINT uq_exercice_favoris UNIQUE (favori_id, exercice_id)
        )');

        // ── MiseDeCote ───────────────────────────────────────
        $this->addSql('CREATE TABLE misedecote (
            id            SERIAL PRIMARY KEY,
            user_id       INT         NOT NULL REFERENCES utilisateur(id) ON DELETE CASCADE,
            date          TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW(),
            discriminant  VARCHAR(20) NOT NULL
        )');
        $this->addSql('COMMENT ON COLUMN misedecote.date IS \'(DC2Type:datetime_immutable)\'');

        $this->addSql('CREATE TABLE articles_misedecote (
            id                SERIAL PRIMARY KEY,
            "MiseDeCote_id"   INT NOT NULL REFERENCES misedecote(id) ON DELETE CASCADE,
            article_id        INT NOT NULL REFERENCES article(id)    ON DELETE CASCADE,
            CONSTRAINT uq_articles_misedecote UNIQUE ("MiseDeCote_id", article_id)
        )');

        $this->addSql('CREATE TABLE exercice_misedecote (
            id                SERIAL PRIMARY KEY,
            "MiseDeCote_id"   INT NOT NULL REFERENCES misedecote(id) ON DELETE CASCADE,
            exercice_id       INT NOT NULL REFERENCES exercice(id)   ON DELETE CASCADE,
            CONSTRAINT uq_exercice_misedecote UNIQUE ("MiseDeCote_id", exercice_id)
        )');

        // ── Resultat ─────────────────────────────────────────
        $this->addSql('CREATE TABLE resultat (
            id              SERIAL PRIMARY KEY,
            score_min       INT          NOT NULL,
            score_max       INT          NOT NULL,
            stresse_level   VARCHAR(50)  NOT NULL,
            stresse_libelle VARCHAR(100) NOT NULL,
            commentaire     TEXT         NOT NULL,
            couleur         VARCHAR(7)   NOT NULL,
            CONSTRAINT chk_score_range CHECK (score_min >= 0 AND score_max > score_min)
        )');

        // ── ScoreBilan ───────────────────────────────────────
        $this->addSql('CREATE TABLE score_bilan (
            id             SERIAL PRIMARY KEY,
            resultat_id    INT       NOT NULL REFERENCES resultat(id),
            score_calcule  INT       NOT NULL,
            date           TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW(),
            CONSTRAINT chk_score CHECK (score_calcule >= 0)
        )');
        $this->addSql('COMMENT ON COLUMN score_bilan.date IS \'(DC2Type:datetime_immutable)\'');

        // ── Bilan (FK vers score_bilan) ──────────────────────
        $this->addSql('CREATE TABLE bilan (
            id        SERIAL PRIMARY KEY,
            user_id   INT  NOT NULL REFERENCES utilisateur(id) ON DELETE CASCADE,
            score_id  INT  REFERENCES score_bilan(id)          ON DELETE SET NULL,
            date      DATE NOT NULL DEFAULT CURRENT_DATE,
            notes     TEXT
        )');

        // ── EvenementStressant ───────────────────────────────
        $this->addSql('CREATE TABLE evenement_stressant (
            id             SERIAL PRIMARY KEY,
            bilan_id       INT          NOT NULL REFERENCES bilan(id) ON DELETE CASCADE,
            libelle        VARCHAR(255) NOT NULL,
            description    TEXT,
            point_stresse  INT          NOT NULL DEFAULT 0,
            date           DATE         NOT NULL DEFAULT CURRENT_DATE,
            CONSTRAINT chk_points CHECK (point_stresse >= 0)
        )');

        // ── ExerciceFait ─────────────────────────────────────
        $this->addSql('CREATE TABLE exercice_fait (
            id              SERIAL PRIMARY KEY,
            bilan_id        INT       NOT NULL REFERENCES bilan(id)    ON DELETE CASCADE,
            exercice_id     INT       NOT NULL REFERENCES exercice(id) ON DELETE CASCADE,
            point_reduction INT       NOT NULL DEFAULT 0,
            done_at         TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW()
        )');
        $this->addSql('COMMENT ON COLUMN exercice_fait.done_at IS \'(DC2Type:datetime_immutable)\'');

        // ── ArticleLu ────────────────────────────────────────
        $this->addSql('CREATE TABLE article_lu (
            id              SERIAL PRIMARY KEY,
            bilan_id        INT       NOT NULL REFERENCES bilan(id)   ON DELETE CASCADE,
            article_id      INT       NOT NULL REFERENCES article(id) ON DELETE CASCADE,
            point_reduction INT       NOT NULL DEFAULT 0,
            read_at         TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL DEFAULT NOW()
        )');
        $this->addSql('COMMENT ON COLUMN article_lu.read_at IS \'(DC2Type:datetime_immutable)\'');

        // ── Index ────────────────────────────────────────────
        $this->addSql('CREATE INDEX idx_utilisateur_role    ON utilisateur(id_role)');
        $this->addSql('CREATE INDEX idx_article_auteur      ON article(id_utilisateur_auteur)');
        $this->addSql('CREATE INDEX idx_article_categorie   ON article(id_categorie)');
        $this->addSql('CREATE INDEX idx_exercice_categorie  ON exercice(id_categorie)');
        $this->addSql('CREATE INDEX idx_favoris_user        ON favoris(user_id)');
        $this->addSql('CREATE INDEX idx_misedecote_user     ON misedecote(user_id)');
        $this->addSql('CREATE INDEX idx_bilan_user          ON bilan(user_id)');
        $this->addSql('CREATE INDEX idx_bilan_score         ON bilan(score_id)');
        $this->addSql('CREATE INDEX idx_score_resultat      ON score_bilan(resultat_id)');
        $this->addSql('CREATE INDEX idx_evenement_bilan     ON evenement_stressant(bilan_id)');
        $this->addSql('CREATE INDEX idx_exercice_fait_bilan ON exercice_fait(bilan_id)');
        $this->addSql('CREATE INDEX idx_article_lu_bilan    ON article_lu(bilan_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS article_lu CASCADE');
        $this->addSql('DROP TABLE IF EXISTS exercice_fait CASCADE');
        $this->addSql('DROP TABLE IF EXISTS evenement_stressant CASCADE');
        $this->addSql('DROP TABLE IF EXISTS bilan CASCADE');
        $this->addSql('DROP TABLE IF EXISTS score_bilan CASCADE');
        $this->addSql('DROP TABLE IF EXISTS resultat CASCADE');
        $this->addSql('DROP TABLE IF EXISTS exercice_misedecote CASCADE');
        $this->addSql('DROP TABLE IF EXISTS articles_misedecote CASCADE');
        $this->addSql('DROP TABLE IF EXISTS misedecote CASCADE');
        $this->addSql('DROP TABLE IF EXISTS exercice_favoris CASCADE');
        $this->addSql('DROP TABLE IF EXISTS articles_favoris CASCADE');
        $this->addSql('DROP TABLE IF EXISTS favoris CASCADE');
        $this->addSql('DROP TABLE IF EXISTS exercice CASCADE');
        $this->addSql('DROP TABLE IF EXISTS article CASCADE');
        $this->addSql('DROP TABLE IF EXISTS categorie CASCADE');
        $this->addSql('DROP TABLE IF EXISTS utilisateur CASCADE');
        $this->addSql('DROP TABLE IF EXISTS role CASCADE');
    }
}
