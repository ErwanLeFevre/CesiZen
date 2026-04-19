<?php

namespace App\Service;

use App\Entity\Article;
use App\Entity\ArticlesFavoris;
use App\Entity\Exercise;
use App\Entity\ExerciceFavoris;
use App\Entity\Favoris;
use App\Entity\User;
use App\Repository\FavorisRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Gestion des favoris (articles + exercices).
 */
class FavorisService
{
    public function __construct(
        private EntityManagerInterface $em,
        private FavorisRepository      $favorisRepository,
    ) {}

    // ── Articles ─────────────────────────────────────────────

    public function toggleArticleFavori(User $user, Article $article): bool
    {
        // Cherche un favori existant pour cet article
        $existing = $this->em->getRepository(ArticlesFavoris::class)
            ->createQueryBuilder('af')
            ->join('af.favoris', 'f')
            ->where('f.user = :user AND af.article = :article')
            ->setParameter('user', $user)
            ->setParameter('article', $article)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($existing) {
            // Supprimer le favori
            $this->em->remove($existing->getFavoris());
            $this->em->flush();
            return false; // retiré
        }

        // Créer le favori
        $favoris = new Favoris('article');
        $favoris->setUser($user);

        $af = new ArticlesFavoris();
        $af->setFavoris($favoris)->setArticle($article);

        $this->em->persist($favoris);
        $this->em->persist($af);
        $this->em->flush();
        return true; // ajouté
    }

    public function isArticleFavori(User $user, Article $article): bool
    {
        $result = $this->em->getRepository(ArticlesFavoris::class)
            ->createQueryBuilder('af')
            ->join('af.favoris', 'f')
            ->where('f.user = :user AND af.article = :article')
            ->setParameter('user', $user)
            ->setParameter('article', $article)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        return $result !== null;
    }

    // ── Exercices ─────────────────────────────────────────────

    public function toggleExerciceFavori(User $user, Exercise $exercice): bool
    {
        $existing = $this->em->getRepository(ExerciceFavoris::class)
            ->createQueryBuilder('ef')
            ->join('ef.favoris', 'f')
            ->where('f.user = :user AND ef.exercice = :exercice')
            ->setParameter('user', $user)
            ->setParameter('exercice', $exercice)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($existing) {
            $this->em->remove($existing->getFavoris());
            $this->em->flush();
            return false;
        }

        $favoris = new Favoris('exercice');
        $favoris->setUser($user);

        $ef = new ExerciceFavoris();
        $ef->setFavoris($favoris)->setExercice($exercice);

        $this->em->persist($favoris);
        $this->em->persist($ef);
        $this->em->flush();
        return true;
    }

    public function isExerciceFavori(User $user, Exercise $exercice): bool
    {
        $result = $this->em->getRepository(ExerciceFavoris::class)
            ->createQueryBuilder('ef')
            ->join('ef.favoris', 'f')
            ->where('f.user = :user AND ef.exercice = :exercice')
            ->setParameter('user', $user)
            ->setParameter('exercice', $exercice)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        return $result !== null;
    }
}
