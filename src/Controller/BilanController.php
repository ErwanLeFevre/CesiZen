<?php

namespace App\Controller;

use App\Entity\Bilan;
use App\Repository\BilanRepository;
use App\Repository\ArticleRepository;
use App\Repository\ExerciseRepository;
use App\Service\BilanService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/bilan')]
#[IsGranted('ROLE_USER')]
class BilanController extends AbstractController
{
    public function __construct(
        private BilanService $bilanService,
    ) {}

    // ── Dashboard bilan ──────────────────────────────────────

    #[Route('', name: 'app_bilan')]
    public function index(BilanRepository $bilanRepo): Response
    {
        $user          = $this->getUser();
        $dernierBilan  = $bilanRepo->findLatestForUser($user);
        $historique    = $bilanRepo->findHistoryForUser($user, 6);

        return $this->render('bilan/index.html.twig', [
            'dernierBilan' => $dernierBilan,
            'historique'   => $historique,
        ]);
    }

    // ── Questionnaire ────────────────────────────────────────

    #[Route('/questionnaire', name: 'app_bilan_questionnaire')]
    public function questionnaire(
        ArticleRepository $articleRepo,
        ExerciseRepository $exerciceRepo
    ): Response {
        // Articles et exercices disponibles pour enrichir le bilan
        $articlesRecents  = $articleRepo->findLatestPublished(6);
        $exercicesRecents = $exerciceRepo->findPublished(6);

        return $this->render('bilan/questionnaire.html.twig', [
            'questions'        => $this->getEvenementsStressants(),
            'articlesRecents'  => $articlesRecents,
            'exercicesRecents' => $exercicesRecents,
        ]);
    }

    // ── Soumission du questionnaire (AJAX) ───────────────────

    #[Route('/submit', name: 'app_bilan_submit', methods: ['POST'])]
    public function submit(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json(['error' => 'Données invalides'], 400);
        }

        try {
            $evenements  = [];
            $evenementsRef = $this->getEvenementsStressants();

            // Construire la liste des événements cochés
            foreach ($data['evenements'] ?? [] as $id => $coche) {
                if ($coche && isset($evenementsRef[$id])) {
                    $evenements[] = [
                        'libelle'     => $evenementsRef[$id]['libelle'],
                        'points'      => $evenementsRef[$id]['points'],
                        'description' => $evenementsRef[$id]['description'] ?? null,
                    ];
                }
            }

            $bilan = $this->bilanService->creerBilanComplet(
                user:        $this->getUser(),
                evenements:  $evenements,
                exerciceIds: $data['exerciceIds'] ?? [],
                articleIds:  $data['articleIds']  ?? [],
                notes:       $data['notes'] ?? null
            );

            $score      = $bilan->getScoreBilan();
            $details    = $this->bilanService->getScoreDetails($bilan);

            return $this->json([
                'bilanId'         => $bilan->getId(),
                'scoreCalcule'    => $score->getScoreCalcule(),
                'stresseLevel'    => $score->getStresseLevel(),
                'stresseLibelle'  => $score->getStresseLibelle(),
                'commentaire'     => $score->getCommentaire(),
                'couleur'         => $score->getCouleur(),
                'details'         => $details,
                'redirectUrl'     => $this->generateUrl('app_bilan_result', ['id' => $bilan->getId()]),
            ]);

        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    // ── Résultat d'un bilan ──────────────────────────────────

    #[Route('/resultat/{id}', name: 'app_bilan_result')]
    public function result(int $id, BilanRepository $bilanRepo): Response
    {
        $bilan = $bilanRepo->findFullBilan($id);

        if (!$bilan) {
            throw $this->createNotFoundException('Bilan non trouvé.');
        }

        // Sécurité : seul le propriétaire ou un admin peut voir le bilan
        if ($bilan->getUser() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException();
        }

        $details = $this->bilanService->getScoreDetails($bilan);

        return $this->render('bilan/result.html.twig', [
            'bilan'   => $bilan,
            'details' => $details,
        ]);
    }

    // ── Données de référence : événements stressants ─────────

    /**
     * Liste de référence des événements stressants (style Holmes-Rahe adapté).
     * points : impact sur le score de stress (0-100 total normalisé)
     */
    private function getEvenementsStressants(): array
    {
        return [
            1  => ['libelle' => 'Décès d\'un proche',              'points' => 20, 'description' => 'Perte d\'un membre de la famille ou ami proche'],
            2  => ['libelle' => 'Divorce ou séparation',           'points' => 16, 'description' => 'Rupture d\'une relation de longue durée'],
            3  => ['libelle' => 'Difficultés financières graves',   'points' => 15, 'description' => 'Dettes importantes, risque de faillite'],
            4  => ['libelle' => 'Maladie ou blessure sérieuse',    'points' => 14, 'description' => 'Problème de santé personnel important'],
            5  => ['libelle' => 'Perte d\'emploi',                 'points' => 13, 'description' => 'Licenciement ou fin de mission'],
            6  => ['libelle' => 'Conflits familiaux fréquents',    'points' => 10, 'description' => 'Tensions régulières avec la famille'],
            7  => ['libelle' => 'Changement de poste ou emploi',   'points' => 10, 'description' => 'Nouvelle responsabilité ou nouveau travail'],
            8  => ['libelle' => 'Pression intense au travail',     'points' => 12, 'description' => 'Surcharge de travail chronique'],
            9  => ['libelle' => 'Déménagement',                    'points' => 8,  'description' => 'Changement de lieu de vie'],
            10 => ['libelle' => 'Troubles du sommeil réguliers',   'points' => 10, 'description' => 'Moins de 6h de sommeil par nuit'],
            11 => ['libelle' => 'Anxiété quotidienne',             'points' => 12, 'description' => 'Sentiment d\'inquiétude permanent'],
            12 => ['libelle' => 'Difficultés de concentration',    'points' => 8,  'description' => 'Incapacité à se concentrer sur les tâches'],
        ];
    }
}
