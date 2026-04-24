<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260424000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Assouplit chk_score_range : score_max >= score_min (au lieu de >)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE resultat DROP CONSTRAINT chk_score_range');
        $this->addSql('ALTER TABLE resultat ADD CONSTRAINT chk_score_range CHECK (score_min >= 0 AND score_max >= score_min)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE resultat DROP CONSTRAINT chk_score_range');
        $this->addSql('ALTER TABLE resultat ADD CONSTRAINT chk_score_range CHECK (score_min >= 0 AND score_max > score_min)');
    }
}
