<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\Emotion;
use App\Entity\Exercise;
use App\Entity\Resultat;
use App\Entity\User;
use App\Form\ArticleFormType;
use App\Form\EmotionFormType;
use App\Form\ExerciseFormType;
use App\Form\ResultatFormType;
use App\Form\UserFormType;
use App\Repository\ArticleRepository;
use App\Repository\BilanRepository;
use App\Repository\EmotionRepository;
use App\Repository\ExerciseRepository;
use App\Repository\ResultatRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    // ── Dashboard ────────────────────────────────────────────

    #[Route('', name: 'app_admin_dashboard')]
    public function dashboard(
        ArticleRepository  $articleRepo,
        ExerciseRepository $exerciseRepo,
        UserRepository     $userRepo,
        BilanRepository    $bilanRepo,
        EmotionRepository  $emotionRepo,
        ResultatRepository $resultatRepo
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'stats' => [
                'articles'  => $articleRepo->count([]),
                'exercices' => $exerciseRepo->count([]),
                'users'     => $userRepo->count([]),
                'bilans'    => $bilanRepo->count([]),
                'emotions'  => $emotionRepo->count([]),
                'resultats' => $resultatRepo->count([]),
            ],
            'latestUsers'    => $userRepo->findBy([], ['createdAt' => 'DESC'], 5),
            'latestArticles' => $articleRepo->findLatestPublished(5),
        ]);
    }

    // ══════════════════════════════════════════════════════════
    //  MODULE 1 – COMPTES UTILISATEURS
    // ══════════════════════════════════════════════════════════

    #[Route('/utilisateurs', name: 'app_admin_users')]
    public function users(UserRepository $repo): Response
    {
        return $this->render('admin/users/index.html.twig', [
            'users' => $repo->findAll(),
        ]);
    }

    #[Route('/utilisateurs/nouveau', name: 'app_admin_user_new')]
    public function newUser(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher,
        \App\Repository\RoleRepository $roleRepo
    ): Response {
        $user = new User();
        $form = $this->createForm(UserFormType::class, $user, ['is_new' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plain = $form->get('plainPassword')->getData();
            $user->setPassword($hasher->hashPassword($user, $plain));
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur créé avec succès !');
            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('admin/users/form.html.twig', [
            'form'  => $form,
            'user'  => $user,
            'isNew' => true,
        ]);
    }

    #[Route('/utilisateurs/{id}/modifier', name: 'app_admin_user_edit')]
    public function editUser(User $user, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(UserFormType::class, $user, ['is_new' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Utilisateur mis à jour !');
            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('admin/users/form.html.twig', [
            'form'  => $form,
            'user'  => $user,
            'isNew' => false,
        ]);
    }

    #[Route('/utilisateurs/{id}/toggle', name: 'app_admin_user_toggle', methods: ['POST'])]
    public function toggleUser(User $user, EntityManagerInterface $em): Response
    {
        $user->setEstActif(!$user->isEstActif());
        $em->flush();
        $status = $user->isEstActif() ? 'activé' : 'désactivé';
        $this->addFlash('success', "Compte {$status}.");
        return $this->redirectToRoute('app_admin_users');
    }

    #[Route('/utilisateurs/{id}/supprimer', name: 'app_admin_user_delete', methods: ['POST'])]
    public function deleteUser(User $user, EntityManagerInterface $em): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            return $this->redirectToRoute('app_admin_users');
        }
        $em->remove($user);
        $em->flush();
        $this->addFlash('success', 'Utilisateur supprimé.');
        return $this->redirectToRoute('app_admin_users');
    }

    // ══════════════════════════════════════════════════════════
    //  MODULE 2 – ARTICLES
    // ══════════════════════════════════════════════════════════

    #[Route('/articles', name: 'app_admin_articles')]
    public function articles(ArticleRepository $repo): Response
    {
        return $this->render('admin/articles/index.html.twig', [
            'articles' => $repo->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/articles/nouveau', name: 'app_admin_article_new')]
    public function newArticle(
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger
    ): Response {
        $article = new Article();
        $form = $this->createForm(ArticleFormType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $article->setSlug(strtolower($slugger->slug($article->getTitre())));
            $article->setAuteur($this->getUser());
            if ($article->isPublished() && !$article->getDatePublication()) {
                $article->setDatePublication(new \DateTimeImmutable());
            }
            $em->persist($article);
            $em->flush();
            $this->addFlash('success', 'Article créé avec succès !');
            return $this->redirectToRoute('app_admin_articles');
        }

        return $this->render('admin/articles/form.html.twig', [
            'form'    => $form,
            'article' => $article,
            'isNew'   => true,
        ]);
    }

    #[Route('/articles/{id}/modifier', name: 'app_admin_article_edit')]
    public function editArticle(
        Article $article,
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger
    ): Response {
        $form = $this->createForm(ArticleFormType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $article->setSlug(strtolower($slugger->slug($article->getTitre())));
            if ($article->isPublished() && !$article->getDatePublication()) {
                $article->setDatePublication(new \DateTimeImmutable());
            }
            $em->flush();
            $this->addFlash('success', 'Article mis à jour !');
            return $this->redirectToRoute('app_admin_articles');
        }

        return $this->render('admin/articles/form.html.twig', [
            'form'    => $form,
            'article' => $article,
            'isNew'   => false,
        ]);
    }

    #[Route('/articles/{id}/supprimer', name: 'app_admin_article_delete', methods: ['POST'])]
    public function deleteArticle(Article $article, EntityManagerInterface $em): Response
    {
        $em->remove($article);
        $em->flush();
        $this->addFlash('success', 'Article supprimé.');
        return $this->redirectToRoute('app_admin_articles');
    }

    // ══════════════════════════════════════════════════════════
    //  MODULE 3 – ACTIVITÉS DE DÉTENTE (EXERCICES)
    // ══════════════════════════════════════════════════════════

    #[Route('/exercices', name: 'app_admin_exercises')]
    public function exercises(ExerciseRepository $repo): Response
    {
        return $this->render('admin/exercises/index.html.twig', [
            'exercises' => $repo->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/exercices/nouveau', name: 'app_admin_exercise_new')]
    public function newExercise(
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger
    ): Response {
        $exercise = new Exercise();
        $form = $this->createForm(ExerciseFormType::class, $exercise);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $exercise->setSlug(strtolower($slugger->slug($exercise->getTitre())));
            $em->persist($exercise);
            $em->flush();
            $this->addFlash('success', 'Exercice créé avec succès !');
            return $this->redirectToRoute('app_admin_exercises');
        }

        return $this->render('admin/exercises/form.html.twig', [
            'form'     => $form,
            'exercise' => $exercise,
            'isNew'    => true,
        ]);
    }

    #[Route('/exercices/{id}/modifier', name: 'app_admin_exercise_edit')]
    public function editExercise(
        Exercise $exercise,
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger
    ): Response {
        $form = $this->createForm(ExerciseFormType::class, $exercise);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $exercise->setSlug(strtolower($slugger->slug($exercise->getTitre())));
            $em->flush();
            $this->addFlash('success', 'Exercice mis à jour !');
            return $this->redirectToRoute('app_admin_exercises');
        }

        return $this->render('admin/exercises/form.html.twig', [
            'form'     => $form,
            'exercise' => $exercise,
            'isNew'    => false,
        ]);
    }

    #[Route('/exercices/{id}/toggle', name: 'app_admin_exercise_toggle', methods: ['POST'])]
    public function toggleExercise(Exercise $exercise, EntityManagerInterface $em): Response
    {
        $exercise->setIsPublished(!$exercise->isPublished());
        $em->flush();
        $status = $exercise->isPublished() ? 'activé' : 'désactivé';
        $this->addFlash('success', "Exercice {$status}.");
        return $this->redirectToRoute('app_admin_exercises');
    }

    #[Route('/exercices/{id}/supprimer', name: 'app_admin_exercise_delete', methods: ['POST'])]
    public function deleteExercise(Exercise $exercise, EntityManagerInterface $em): Response
    {
        $em->remove($exercise);
        $em->flush();
        $this->addFlash('success', 'Exercice supprimé.');
        return $this->redirectToRoute('app_admin_exercises');
    }

    // ══════════════════════════════════════════════════════════
    //  MODULE 4 – TRACKER D'ÉMOTIONS
    // ══════════════════════════════════════════════════════════

    #[Route('/emotions', name: 'app_admin_emotions')]
    public function emotions(EmotionRepository $repo): Response
    {
        return $this->render('admin/emotions/index.html.twig', [
            'emotions' => $repo->findBy([], ['libelle' => 'ASC']),
        ]);
    }

    #[Route('/emotions/nouvelle', name: 'app_admin_emotion_new')]
    public function newEmotion(Request $request, EntityManagerInterface $em): Response
    {
        $emotion = new Emotion();
        $form = $this->createForm(EmotionFormType::class, $emotion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($emotion);
            $em->flush();
            $this->addFlash('success', 'Émotion créée avec succès !');
            return $this->redirectToRoute('app_admin_emotions');
        }

        return $this->render('admin/emotions/form.html.twig', [
            'form'    => $form,
            'emotion' => $emotion,
            'isNew'   => true,
        ]);
    }

    #[Route('/emotions/{id}/modifier', name: 'app_admin_emotion_edit')]
    public function editEmotion(Emotion $emotion, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EmotionFormType::class, $emotion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Émotion mise à jour !');
            return $this->redirectToRoute('app_admin_emotions');
        }

        return $this->render('admin/emotions/form.html.twig', [
            'form'    => $form,
            'emotion' => $emotion,
            'isNew'   => false,
        ]);
    }

    #[Route('/emotions/{id}/toggle', name: 'app_admin_emotion_toggle', methods: ['POST'])]
    public function toggleEmotion(Emotion $emotion, EntityManagerInterface $em): Response
    {
        $emotion->setIsActive(!$emotion->isActive());
        $em->flush();
        $this->addFlash('success', 'Statut de l\'émotion mis à jour.');
        return $this->redirectToRoute('app_admin_emotions');
    }

    #[Route('/emotions/{id}/supprimer', name: 'app_admin_emotion_delete', methods: ['POST'])]
    public function deleteEmotion(Emotion $emotion, EntityManagerInterface $em): Response
    {
        $em->remove($emotion);
        $em->flush();
        $this->addFlash('success', 'Émotion supprimée.');
        return $this->redirectToRoute('app_admin_emotions');
    }

    // ══════════════════════════════════════════════════════════
    //  MODULE 5 – DIAGNOSTIC (Résultats & Événements)
    // ══════════════════════════════════════════════════════════

    #[Route('/diagnostic', name: 'app_admin_diagnostic')]
    public function diagnostic(ResultatRepository $resultatRepo): Response
    {
        return $this->render('admin/diagnostic/index.html.twig', [
            'resultats'  => $resultatRepo->findBy([], ['scoreMin' => 'ASC']),
            'evenements' => $this->getEvenementsRef(),
        ]);
    }

    // ── Résultats ──────────────────────────────────────────

    #[Route('/diagnostic/resultats/nouveau', name: 'app_admin_resultat_new')]
    public function newResultat(Request $request, EntityManagerInterface $em): Response
    {
        $resultat = new Resultat();
        $form = $this->createForm(ResultatFormType::class, $resultat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($resultat);
            $em->flush();
            $this->addFlash('success', 'Palier de résultat créé !');
            return $this->redirectToRoute('app_admin_diagnostic');
        }

        return $this->render('admin/diagnostic/resultat_form.html.twig', [
            'form'     => $form,
            'resultat' => $resultat,
            'isNew'    => true,
        ]);
    }

    #[Route('/diagnostic/resultats/{id}/modifier', name: 'app_admin_resultat_edit')]
    public function editResultat(Resultat $resultat, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ResultatFormType::class, $resultat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Palier mis à jour !');
            return $this->redirectToRoute('app_admin_diagnostic');
        }

        return $this->render('admin/diagnostic/resultat_form.html.twig', [
            'form'     => $form,
            'resultat' => $resultat,
            'isNew'    => false,
        ]);
    }

    #[Route('/diagnostic/resultats/{id}/supprimer', name: 'app_admin_resultat_delete', methods: ['POST'])]
    public function deleteResultat(Resultat $resultat, EntityManagerInterface $em): Response
    {
        $em->remove($resultat);
        $em->flush();
        $this->addFlash('success', 'Palier supprimé.');
        return $this->redirectToRoute('app_admin_diagnostic');
    }

    // ── Événements de référence (config JSON) ──────────────

    #[Route('/diagnostic/evenements', name: 'app_admin_evenements')]
    public function evenements(): Response
    {
        return $this->render('admin/diagnostic/evenements.html.twig', [
            'evenements' => $this->getEvenementsRef(),
        ]);
    }

    #[Route('/diagnostic/evenements/sauvegarder', name: 'app_admin_evenements_save', methods: ['POST'])]
    public function saveEvenements(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['evenements'])) {
            return $this->json(['error' => 'Données invalides'], 400);
        }

        // Sauvegarde dans un fichier de config JSON
        $configPath = $this->getParameter('kernel.project_dir') . '/config/evenements_stress.json';
        file_put_contents($configPath, json_encode($data['evenements'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $this->json(['success' => true, 'message' => 'Événements sauvegardés !']);
    }

    // ── Helper : liste de référence des événements ──────────

    private function getEvenementsRef(): array
    {
        $configPath = $this->getParameter('kernel.project_dir') . '/config/evenements_stress.json';

        if (file_exists($configPath)) {
            $data = json_decode(file_get_contents($configPath), true);
            if ($data) return $data;
        }

        // Valeurs par défaut
        return [
            1  => ['libelle' => 'Décès d\'un proche',             'points' => 20, 'description' => 'Perte d\'un membre de la famille ou ami proche'],
            2  => ['libelle' => 'Divorce ou séparation',          'points' => 16, 'description' => 'Rupture d\'une relation de longue durée'],
            3  => ['libelle' => 'Difficultés financières graves',  'points' => 15, 'description' => 'Dettes importantes, risque de faillite'],
            4  => ['libelle' => 'Maladie ou blessure sérieuse',   'points' => 14, 'description' => 'Problème de santé personnel important'],
            5  => ['libelle' => 'Perte d\'emploi',                'points' => 13, 'description' => 'Licenciement ou fin de mission'],
            6  => ['libelle' => 'Conflits familiaux fréquents',   'points' => 10, 'description' => 'Tensions régulières avec la famille'],
            7  => ['libelle' => 'Changement de poste ou emploi',  'points' => 10, 'description' => 'Nouvelle responsabilité ou nouveau travail'],
            8  => ['libelle' => 'Pression intense au travail',    'points' => 12, 'description' => 'Surcharge de travail chronique'],
            9  => ['libelle' => 'Déménagement',                   'points' => 8,  'description' => 'Changement de lieu de vie'],
            10 => ['libelle' => 'Troubles du sommeil réguliers',  'points' => 10, 'description' => 'Moins de 6h de sommeil par nuit'],
            11 => ['libelle' => 'Anxiété quotidienne',            'points' => 12, 'description' => 'Sentiment d\'inquiétude permanent'],
            12 => ['libelle' => 'Difficultés de concentration',   'points' => 8,  'description' => 'Incapacité à se concentrer sur les tâches'],
        ];
    }
}
