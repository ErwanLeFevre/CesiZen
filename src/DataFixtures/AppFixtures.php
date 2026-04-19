<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\Exercise;
use App\Entity\Resultat;
use App\Entity\Role;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\AsciiSlugger;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        $slugger = new AsciiSlugger('fr');

        // ── Rôles ─────────────────────────────────────────────
        $roleUser = (new Role())->setLibelle('ROLE_USER');
        $roleAdmin = (new Role())->setLibelle('ROLE_ADMIN');
        $manager->persist($roleUser);
        $manager->persist($roleAdmin);

        // ── Résultats pré-enregistrés ────────────────────────
        $resultats = [
            [0,  29,  'faible',   'Pas stressé',
             'Votre score indique un niveau de stress très bas. Vous gérez bien votre quotidien. Continuez à pratiquer vos activités bien-être et maintenez vos bonnes habitudes.',
             '#4a9b52'],
            [30, 59,  'modéré',   'Modérément stressé',
             "Votre score indique que vous avez vécu plusieurs changements significatifs récemment. Votre capacité d'adaptation est sollicitée.\n\nNotre conseil : Ne minimisez pas votre fatigue. C'est le moment idéal pour intégrer des pauses actives dans votre quotidien avant que le stress ne devienne chronique.",
             '#e8b800'],
            [60, 79,  'élevé',    'Stressé',
             "Votre score indique un niveau de stress élevé. Votre système nerveux est sous tension.\n\nNotre conseil : Réduisez vos engagements non essentiels. Pratiquez quotidiennement des exercices de respiration et envisagez de consulter un professionnel.",
             '#e07b00'],
            [80, 100, 'critique', 'Très stressé',
             "Votre score indique un niveau de stress critique. Il est fortement recommandé de consulter un professionnel de santé.\n\nNotre conseil urgent : Prenez soin de vous en priorité. Utilisez nos exercices de relaxation d'urgence et faites-vous accompagner.",
             '#c0392b'],
        ];

        foreach ($resultats as [$min, $max, $level, $libelle, $commentaire, $couleur]) {
            $r = (new Resultat())
                ->setScoreMin($min)->setScoreMax($max)
                ->setStresseLevel($level)->setStresseLibelle($libelle)
                ->setCommentaire($commentaire)->setCouleur($couleur);
            $manager->persist($r);
        }

        // ── Utilisateurs ──────────────────────────────────────
        $admin = new User();
        $admin->setRole($roleAdmin)
              ->setPrenom('Admin')->setNom('CESIZen')
              ->setEmail('admin@cesizen.fr')
              ->setPassword($this->hasher->hashPassword($admin, 'Admin1234!'));
        $manager->persist($admin);

        $user = new User();
        $user->setRole($roleUser)
             ->setPrenom('Marie')->setNom('Dupont')
             ->setEmail('marie@exemple.fr')
             ->setPassword($this->hasher->hashPassword($user, 'User1234!'));
        $manager->persist($user);

        // ── Catégories ────────────────────────────────────────
        $cats = [
            'Stress & Anxiété', 'Sommeil', 'Méditation',
            'Nutrition & Mental', 'Sport & Mental', 'Relations',
            'Respiration', 'Relaxation', 'Yoga', 'Cognitif',
        ];
        $catEntities = [];
        foreach ($cats as $nom) {
            $cat = (new Category())->setLibelle($nom);
            $manager->persist($cat);
            $catEntities[$nom] = $cat;
        }

        // ── Articles ──────────────────────────────────────────
        $articles = [
            ['Comprendre le stress chronique', 'Stress & Anxiété', true,
             'Le stress chronique est affaiblissant. Il découle d\'une exposition prolongée et répétée avec l\'agent stressant.',
             "Le stress chronique est l'une des problématiques de santé mentale les plus répandues.\n\nContrairement au stress aigu, le stress chronique persiste sur une longue période. Le corps reste en état d'alerte permanent, libérant continuellement du cortisol et de l'adrénaline.\n\nLes conséquences peuvent être graves : troubles du sommeil, problèmes cardiovasculaires, affaiblissement du système immunitaire.\n\nDes techniques comme la méditation, la respiration profonde et l'exercice physique régulier peuvent significativement réduire le stress chronique.",
             'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&auto=format&fit=crop', 7, 5],
            ['Les bienfaits du Yoga', 'Méditation', true,
             'Le Yoga est une pratique traditionnelle cherchant à réunir l\'individu avec le principe de toute existence.',
             "Le yoga est bien plus qu'une simple pratique physique. C'est un art de vivre complet qui unit le corps, l'esprit et l'âme.\n\nDe nombreuses études scientifiques ont démontré que la pratique régulière réduit le stress, améliore la flexibilité, favorise un meilleur sommeil et renforce la conscience corporelle.",
             'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&auto=format&fit=crop', 5, 5],
            ['5 astuces pour mieux dormir', 'Sommeil', true,
             'Le sommeil est fondamental pour notre équilibre mental. Voici 5 conseils pratiques pour améliorer la qualité de vos nuits.',
             "Un sommeil de qualité est l'un des piliers fondamentaux de la santé mentale.\n\n1. Respectez un rythme régulier\n2. Créez un environnement propice (sombre, frais, silencieux)\n3. Limitez les écrans avant le coucher\n4. Pratiquez une routine de relaxation\n5. Évitez la caféine après 14h",
             'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?w=800&auto=format&fit=crop', 4, 8],
            ['L\'impact du sport sur le mental', 'Sport & Mental', true,
             'L\'activité physique régulière a un impact profond et mesurable sur notre santé mentale.',
             "L'exercice physique libère des endorphines, de la sérotonine et de la dopamine — les neurotransmetteurs du bien-être.\n\nL'OMS recommande 150 minutes d'activité modérée par semaine. Même 20 minutes de marche rapide quotidienne peuvent faire une différence significative.",
             'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&auto=format&fit=crop', 6, 5],
            ['La pleine conscience au quotidien', 'Méditation', false,
             'La pleine conscience (mindfulness) n\'est pas réservée aux séances de méditation.',
             "La pleine conscience consiste à porter son attention sur le moment présent, sans jugement.\n\nDes centaines d'études scientifiques ont démontré ses bienfaits sur la réduction de l'anxiété et de la dépression.",
             'https://images.unsplash.com/photo-1508672019048-805c876b67e2?w=800&auto=format&fit=crop', 5, 6],
            ['Alimentation et santé mentale', 'Nutrition & Mental', false,
             'L\'axe intestin-cerveau est une découverte majeure de la neuroscience moderne.',
             "L'intestin produit 95% de la sérotonine de l'organisme. Ce que vous mangez influence directement votre humeur.\n\nLes oméga-3, probiotiques et magnésium sont particulièrement bénéfiques pour la santé mentale.",
             'https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800&auto=format&fit=crop', 6, 4],
        ];

        foreach ($articles as [$titre, $cat, $featured, $desc, $contenu, $img, $duree, $pointReduction]) {
            $art = new Article();
            $art->setTitre($titre)
                ->setSlug(strtolower($slugger->slug($titre)))
                ->setDescription($desc)
                ->setContenu($contenu)
                ->setImageUrl($img)
                ->setDuree($duree)
                ->setPointReduction($pointReduction)
                ->setIsFeatured($featured)
                ->setIsPublished(true)
                ->setDatePublication(new \DateTimeImmutable('-'.random_int(1,30).' days'))
                ->setCategory($catEntities[$cat])
                ->setAuteur($admin);
            $manager->persist($art);
        }

        // ── Exercices ─────────────────────────────────────────
        $exercices = [
            ['Cohérence cardiaque 4-4-6', 'Respiration', Exercise::TYPE_BREATHING,
             'La cohérence cardiaque régule le système nerveux autonome et réduit instantanément le stress.',
             "Installez-vous confortablement, le dos droit.\nInhalez lentement par le nez pendant 4 secondes.\nRetenez votre souffle pendant 4 secondes.\nExpirez lentement par la bouche pendant 6 secondes.\nRépétez ce cycle 6 fois minimum.",
             5, 'débutant', 10,
             'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&auto=format&fit=crop'],
            ['Body Scan – Scan corporel', 'Relaxation', Exercise::TYPE_RELAXATION,
             'Technique de relaxation issue de la pleine conscience pour parcourir mentalement chaque partie du corps.',
             "Allongez-vous confortablement sur le dos.\nFermez les yeux et prenez 3 respirations profondes.\nPortez votre attention sur vos pieds, puis remontez progressivement.\nTerminez par le visage : mâchoire détendue, front lisse.",
             15, 'débutant', 15,
             'https://images.unsplash.com/photo-1593811167562-9cef47bfc4d7?w=800&auto=format&fit=crop'],
            ['Méditation pleine conscience – 10 min', 'Méditation', Exercise::TYPE_MEDITATION,
             'Une séance de méditation guidée pour développer la pleine conscience et apaiser le mental.',
             "Asseyez-vous confortablement, le dos droit.\nFermez doucement les yeux.\nPortez votre attention sur votre respiration.\nQuand votre esprit s'échappe, ramenez-le à la respiration sans vous juger.\nObservez vos pensées comme des nuages qui passent.",
             10, 'intermédiaire', 12,
             'https://images.unsplash.com/photo-1508672019048-805c876b67e2?w=800&auto=format&fit=crop'],
            ['Salutation au soleil', 'Yoga', Exercise::TYPE_YOGA,
             'Séquence de postures idéale pour commencer la journée, étirer le corps et calmer l\'esprit.',
             "Debout, mains en prière (Tadasana).\nLevez les bras au ciel (Urdhva Hastasana).\nPenchez-vous en avant, mains vers le sol.\nReculez en planche puis descendez au sol.\nRemontez en Cobra, puis en Chien tête en bas.\nRevenez en position debout. Répétez 3 à 5 fois.",
             12, 'intermédiaire', 10,
             'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&auto=format&fit=crop'],
            ['Technique STOP anti-anxiété', 'Cognitif', Exercise::TYPE_COGNITIVE,
             'Outil cognitif rapide pour interrompre une spirale anxieuse et reprendre le contrôle.',
             "S – STOP : dites mentalement \"STOP\" dès que l'anxiété monte.\nT – TAKE A BREATH : inspirez 4 secondes, expirez 6 secondes.\nO – OBSERVE : que se passe-t-il en vous sans jugement ?\nP – PROCEED : reprenez vos activités consciemment.",
             5, 'débutant', 8,
             'https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?w=800&auto=format&fit=crop'],
            ['Respiration 4-7-8 pour l\'endormissement', 'Respiration', Exercise::TYPE_BREATHING,
             'Technique du Dr Andrew Weil qui active le système nerveux parasympathique.',
             "Inspirez silencieusement par le nez pendant 4 secondes.\nRetenez votre souffle pendant 7 secondes.\nExpirez complètement par la bouche pendant 8 secondes.\nRépétez 4 cycles. Avec la pratique, allez jusqu'à 8 cycles.",
             8, 'débutant', 12,
             'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?w=800&auto=format&fit=crop'],
        ];

        foreach ($exercices as [$titre, $cat, $type, $desc, $instruction, $duree, $diff, $pointReduction, $img]) {
            $ex = new Exercise();
            $ex->setTitre($titre)
               ->setSlug(strtolower($slugger->slug($titre)))
               ->setDescription($desc)
               ->setInstruction($instruction)
               ->setType($type)
               ->setDuree($duree)
               ->setDifficulte($diff)
               ->setPointReduction($pointReduction)
               ->setIsPublished(true)
               ->setDatePublication(new \DateTimeImmutable('-'.random_int(1,30).' days'))
               ->setCategory($catEntities[$cat]);
            $manager->persist($ex);
        }

        $manager->flush();
    }
}
