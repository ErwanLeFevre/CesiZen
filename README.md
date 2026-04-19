# 🧘 CESIZen – Application de Santé Mentale

> Application web Symfony 7.1 • PHP 8.2+ • PostgreSQL

---

## 📋 Fonctionnalités

| Page | Accès | Description |
|------|-------|-------------|
| **Accueil** | Public | Articles "À la une", derniers articles, exercices du moment |
| **Articles** | Public | Liste, filtrage par catégorie, favoris (connecté) |
| **Exercices** | Public | Exercices guidés avec minuteur interactif |
| **Connexion / Inscription** | Visiteur | Formulaire sécurisé avec CSRF |
| **Bilan Stress** | Connecté | Questionnaire 12 questions, jauge SVG animée, historique |
| **Administration** | Admin | CRUD Articles, Exercices, gestion utilisateurs |

---

## 🚀 Installation

### 1. Prérequis

```bash
php --version   # >= 8.2
composer --version
psql --version  # PostgreSQL 14+
```

### 2. Cloner / déposer le projet

```bash
# Placez le dossier cesizen/ dans votre répertoire web
cd cesizen
```

### 3. Installer les dépendances PHP

```bash
composer install
```

### 4. Configurer l'environnement

Copiez `.env` et adaptez les valeurs :

```bash
cp .env .env.local
```

Éditez `.env.local` :

```dotenv
APP_ENV=dev
APP_SECRET=changez_cette_valeur_32_caracteres_minimum

# ⚠️  Adaptez à votre config PostgreSQL
DATABASE_URL="postgresql://VOTRE_USER:VOTRE_MDP@127.0.0.1:5432/cesizen_db?serverVersion=15&charset=utf8"
```

### 5. Créer la base de données PostgreSQL

```bash
# Option A – via la commande Symfony (recommandé)
php bin/console doctrine:database:create

# Option B – manuellement dans psql
psql -U postgres
CREATE DATABASE cesizen_db;
CREATE USER cesizen_user WITH ENCRYPTED PASSWORD 'cesizen_password';
GRANT ALL PRIVILEGES ON DATABASE cesizen_db TO cesizen_user;
\q
```

### 6. Exécuter les migrations

```bash
php bin/console doctrine:migrations:migrate
```

### 7. Charger les données de démonstration (fixtures)

```bash
# Installe d'abord le bundle fixtures si pas encore fait
composer require --dev doctrine/doctrine-fixtures-bundle

php bin/console doctrine:fixtures:load
```

Cela crée :
- 👤 **Admin** : `admin@cesizen.fr` / `Admin1234!`
- 👤 **Utilisateur** : `marie@exemple.fr` / `User1234!`
- 📰 **6 articles** publiés (dont 4 "À la une")
- 🧘 **6 exercices** (respiration, méditation, yoga, cognitif…)

### 8. Lancer le serveur de développement

```bash
# Avec le serveur Symfony CLI (recommandé)
symfony server:start

# OU avec PHP built-in
php -S localhost:8000 -t public/
```

Ouvrez : **http://localhost:8000**

---

## 🗂️ Structure du projet

```
cesizen/
├── config/
│   ├── bundles.php
│   ├── routes.yaml
│   ├── services.yaml
│   └── packages/
│       ├── doctrine.yaml         # Config PostgreSQL
│       ├── doctrine_migrations.yaml
│       ├── framework.yaml
│       ├── security.yaml         # Firewall, rôles
│       ├── twig.yaml
│       └── web_profiler.yaml
│
├── migrations/
│   └── Version20240101000000.php # Migration initiale (toutes les tables)
│
├── public/
│   ├── index.php                 # Point d'entrée Symfony
│   └── css/
│       └── app.css               # Styles CESIZen (vert/jaune, responsive)
│
├── src/
│   ├── Controller/
│   │   ├── HomeController.php        # Page d'accueil
│   │   ├── SecurityController.php    # Connexion / Inscription / Déconnexion
│   │   ├── ArticleController.php     # Liste, détail, favoris
│   │   ├── ExerciseController.php    # Liste, détail avec minuteur
│   │   ├── BilanController.php       # Questionnaire, résultat, historique
│   │   └── AdminController.php       # Back-office (ROLE_ADMIN)
│   │
│   ├── Entity/
│   │   ├── User.php                  # Utilisateur (UserInterface)
│   │   ├── Category.php              # Catégories d'articles
│   │   ├── Article.php               # Articles publiables
│   │   ├── Exercise.php              # Exercices guidés
│   │   └── StressAssessment.php      # Bilan de stress
│   │
│   ├── Form/
│   │   ├── RegistrationFormType.php
│   │   ├── ArticleFormType.php
│   │   └── ExerciseFormType.php
│   │
│   ├── Repository/
│   │   ├── ArticleRepository.php
│   │   ├── CategoryRepository.php
│   │   ├── ExerciseRepository.php
│   │   ├── StressAssessmentRepository.php
│   │   └── UserRepository.php
│   │
│   ├── DataFixtures/
│   │   └── AppFixtures.php           # Données de démo
│   │
│   └── Kernel.php
│
└── templates/
    ├── base.html.twig                # Layout principal (navbar + bottom nav)
    ├── home/
    │   └── index.html.twig           # Page d'accueil
    ├── security/
    │   ├── login.html.twig           # Page de connexion (maquette fidèle)
    │   └── register.html.twig        # Inscription
    ├── article/
    │   ├── index.html.twig           # Liste articles + filtres catégories
    │   └── show.html.twig            # Article détail + favoris + articles liés
    ├── exercise/
    │   ├── index.html.twig           # Liste exercices + filtres type
    │   └── show.html.twig            # Exercice + minuteur interactif JS
    ├── bilan/
    │   ├── index.html.twig           # Dashboard bilan (jauge stress SVG)
    │   ├── questionnaire.html.twig   # Questionnaire 12 questions interactif
    │   └── result.html.twig          # Résultat détaillé avec conseils
    └── admin/
        ├── dashboard.html.twig
        ├── articles/
        │   ├── index.html.twig
        │   └── form.html.twig
        ├── exercises/
        │   ├── index.html.twig
        │   └── form.html.twig
        └── users/
            └── index.html.twig
```

---

## 🎨 Palette de couleurs

| Variable CSS | Valeur | Usage |
|---|---|---|
| `--green-primary` | `#4a9b52` | Boutons, liens, navbar |
| `--yellow-primary` | `#e8b800` | Accents, barre de nav |
| `--green-mint` | `#e8f5e9` | Fonds de cards |
| `--bg-page` | `#f5faf5` | Fond général |

---

## 🔐 Rôles et sécurité

| Route | Rôle requis |
|---|---|
| `/` | Public |
| `/articles/**` | Public |
| `/exercices/**` | Public |
| `/connexion` | Public (redirige si déjà connecté) |
| `/bilan/**` | `ROLE_USER` |
| `/admin/**` | `ROLE_ADMIN` |

---

## 🗄️ Modèle de données

```
user ────────────────────────────────────────┐
  │ 1                                         │
  │ n                                         │ n:n
stress_assessment                    user_favorite_articles
                                              │ n
article ─── category                         │
  │ n    1                                    │
  │──────────────────────────────────────────┘
  n
exercise (indépendant)
```

---

## ⚙️ Commandes utiles

```bash
# Vider le cache
php bin/console cache:clear

# Régénérer les proxies Doctrine
php bin/console doctrine:cache:clear-metadata

# Créer une nouvelle migration après modification d'une entité
php bin/console doctrine:migrations:diff

# Créer un utilisateur admin en ligne de commande
php bin/console doctrine:query:sql "UPDATE \"user\" SET is_admin=true WHERE email='votre@email.fr'"

# Voir toutes les routes
php bin/console debug:router
```

---

## 🐛 Dépannage

**Erreur "Table not found"**  
→ Vérifiez que les migrations ont bien été exécutées : `php bin/console doctrine:migrations:status`

**Erreur d'authentification PostgreSQL**  
→ Vérifiez `DATABASE_URL` dans `.env.local` et les droits PostgreSQL

**Page blanche / erreur 500**  
→ Consultez `var/log/dev.log` ou activez `APP_DEBUG=1` dans `.env.local`

**Assets CSS non chargés**  
→ Vérifiez que `public/css/app.css` existe et lancez `php bin/console assets:install`

---

## 📦 Dépendances principales

| Package | Version | Usage |
|---|---|---|
| `symfony/framework-bundle` | 7.1 | Core Symfony |
| `symfony/security-bundle` | 7.1 | Auth & rôles |
| `doctrine/orm` | 3.x | ORM PostgreSQL |
| `symfony/twig-bundle` | 7.1 | Templates |
| `symfony/form` | 7.1 | Formulaires |
| `symfony/validator` | 7.1 | Validation |
| `symfony/password-hasher` | 7.1 | Hash bcrypt |

---

*CESIZen © 2024 – Projet CESI*
