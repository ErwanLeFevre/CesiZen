<?php

namespace App\Service;

use App\Entity\Bilan;
use App\Entity\ScoreBilan;
use App\Entity\User;
use App\Entity\EvenementStressant;
use App\Entity\ExerciceFait;
use App\Entity\ArticleLu;
use App\Entity\Exercise;
use App\Entity\Article;
use App\Repository\ResultatRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service de calcul et de gestion des bilans de stress.
 *
 * Logique :
 *   score = Σ(points_stressants) - Σ(points_réduction exercices) - Σ(points_réduction articles)
 *   score final normalisé entre 0 et 100
 *   → recherche du Resultat pré-enregistré correspondant
 *   → création du ScoreBilan
 *   → mise à jour du Bilan avec le score
 */
class BilanService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ResultatRepository     $resultatRepository,
    ) {}

    // ── Créer un nouveau bilan vide ──────────────────────────

    public function creerBilan(User $user, ?string $notes = null): Bilan
    {
        $bilan = new Bilan();
        $bilan->setUser($user);
        if ($notes) {
            $bilan->setNotes($notes);
        }
        $this->em->persist($bilan);
        return $bilan;
    }

    // ── Ajouter un événement stressant ───────────────────────

    public function ajouterEvenement(
        Bilan  $bilan,
        string $libelle,
        int    $points,
        ?string $description = null,
        ?\DateTimeInterface $date = null
    ): EvenementStressant {
        $evenement = new EvenementStressant();
        $evenement->setLibelle($libelle)
                  ->setPointStresse($points)
                  ->setDescription($description)
                  ->setDate($date ?? new \DateTimeImmutable());

        $bilan->addEvenementStressant($evenement);
        $this->em->persist($evenement);
        return $evenement;
    }

    // ── Enregistrer un exercice fait ─────────────────────────

    public function enregistrerExerciceFait(Bilan $bilan, Exercise $exercice): ExerciceFait
    {
        $fait = new ExerciceFait();
        $fait->setExercice($exercice); // auto-copie le pointReduction
        $bilan->addExerciceFait($fait);
        $this->em->persist($fait);
        return $fait;
    }

    // ── Enregistrer un article lu ────────────────────────────

    public function enregistrerArticleLu(Bilan $bilan, Article $article): ArticleLu
    {
        $lu = new ArticleLu();
        $lu->setArticle($article); // auto-copie le pointReduction
        $bilan->addArticleLu($lu);
        $this->em->persist($lu);
        return $lu;
    }

    // ── Calculer et finaliser le score ───────────────────────

    /**
     * Calcule le score du bilan, trouve le Resultat correspondant,
     * crée le ScoreBilan et le lie au Bilan.
     *
     * @throws \RuntimeException si aucun Resultat ne correspond au score
     */
    public function calculerEtFinaliser(Bilan $bilan): ScoreBilan
    {
        // 1. Calcul du score brut (0-100)
        $scoreCalcule = $bilan->calculerScore();

        // 2. Trouver le résultat pré-enregistré correspondant
        $resultat = $this->resultatRepository->findByScore($scoreCalcule);

        if (!$resultat) {
            throw new \RuntimeException(
                sprintf('Aucun résultat pré-enregistré trouvé pour le score %d.', $scoreCalcule)
            );
        }

        // 3. Créer le ScoreBilan
        $scoreBilan = new ScoreBilan();
        $scoreBilan->setScoreCalcule($scoreCalcule)
                   ->setResultat($resultat);

        $this->em->persist($scoreBilan);

        // 4. Lier le score au bilan (FK dans Bilan)
        $bilan->setScoreBilan($scoreBilan);

        // 5. Persister
        $this->em->flush();

        return $scoreBilan;
    }

    // ── Créer un bilan complet en une seule fois ─────────────

    /**
     * Méthode tout-en-un pour le questionnaire du front :
     * crée le bilan, ajoute les éléments et calcule le score.
     *
     * @param array $evenements  [['libelle'=>'...', 'points'=>15, 'description'=>'...'], ...]
     * @param array $exerciceIds IDs des exercices réalisés
     * @param array $articleIds  IDs des articles lus
     */
    public function creerBilanComplet(
        User   $user,
        array  $evenements,
        array  $exerciceIds = [],
        array  $articleIds = [],
        ?string $notes = null
    ): Bilan {
        $bilan = $this->creerBilan($user, $notes);

        // Événements stressants
        foreach ($evenements as $data) {
            $this->ajouterEvenement(
                $bilan,
                $data['libelle'],
                (int) ($data['points'] ?? 0),
                $data['description'] ?? null,
                isset($data['date']) ? new \DateTimeImmutable($data['date']) : null
            );
        }

        // Exercices faits
        if (!empty($exerciceIds)) {
            $exercices = $this->em->getRepository(\App\Entity\Exercise::class)
                ->findBy(['id' => $exerciceIds]);
            foreach ($exercices as $exercice) {
                $this->enregistrerExerciceFait($bilan, $exercice);
            }
        }

        // Articles lus
        if (!empty($articleIds)) {
            $articles = $this->em->getRepository(\App\Entity\Article::class)
                ->findBy(['id' => $articleIds]);
            foreach ($articles as $article) {
                $this->enregistrerArticleLu($bilan, $article);
            }
        }

        // Calcul final
        $this->em->persist($bilan);
        $this->calculerEtFinaliser($bilan);

        return $bilan;
    }

    // ── Helpers de présentation ──────────────────────────────

    /**
     * Décompose le score pour l'affichage (utile dans les templates)
     */
    public function getScoreDetails(Bilan $bilan): array
    {
        $pointsStress    = 0;
        $pointsReduction = 0;

        foreach ($bilan->getEvenementsStressants() as $e) {
            $pointsStress += $e->getPointStresse();
        }
        foreach ($bilan->getExercicesFaits() as $e) {
            $pointsReduction += $e->getPointReduction();
        }
        foreach ($bilan->getArticlesLus() as $a) {
            $pointsReduction += $a->getPointReduction();
        }

        return [
            'points_stress'    => $pointsStress,
            'points_reduction' => $pointsReduction,
            'score_brut'       => $pointsStress,
            'score_final'      => max(0, min(100, $pointsStress - $pointsReduction)),
        ];
    }
}
