# DOSSIER BLOC 3 — Déployer et sécuriser les applications informatiques
## Projet CESIZen — Application de santé mentale

**Référence** : INFCDAAL3  
**Promotion** : CDA 2023–2024  
**Candidat** : Erwan Lefèvre  
**Date** : Mai 2026  

---

# TABLE DES MATIÈRES

1. [Introduction et contexte du projet](#1-introduction-et-contexte)
2. [Plan de déploiement](#2-plan-de-déploiement)
   - 2.1 Architecture globale
   - 2.2 Description des environnements
   - 2.3 Ressources nécessaires
   - 2.4 Versioning — Git & GitHub
   - 2.5 Intégration continue et déploiement automatisé (CI/CD)
   - 2.6 Configuration de l'environnement de démonstration
3. [Plan de maintenance](#3-plan-de-maintenance)
   - 3.1 Outil de gestion des évolutions — GitHub Issues & Projects
   - 3.2 Organisation et méthodologie de gestion des anomalies
   - 3.3 Garanties d'évolutivité — Veille technologique
4. [Plan de sécurisation](#4-plan-de-sécurisation)
   - 4.1 Analyse des vulnérabilités et risques
   - 4.2 Matrice de risques et criticités
   - 4.3 Actions correctives et préventives
   - 4.4 Gestion de crise en cas d'attaques
   - 4.5 Données personnelles et RGPD
   - 4.6 Bonnes pratiques de développement

---

# 1. INTRODUCTION ET CONTEXTE

## 1.1 Présentation du projet

CESIZen est une plateforme web grand public dédiée à la santé mentale et à la gestion du stress, développée dans le cadre d'une simulation de commande du Ministère de la Santé et de la Prévention. L'application offre :

- Un **module d'informations** sur la santé mentale (articles, ressources)
- Un **diagnostic de stress** basé sur l'échelle de Holmes et Rahe
- Des **exercices de respiration** (cohérence cardiaque)
- Un **tracker d'émotions** personnel

## 1.2 Stack technique retenu

| Composant | Technologie | Version |
|-----------|-------------|---------|
| Framework backend | Symfony | 7.1 |
| Langage | PHP | 8.2+ |
| ORM | Doctrine | 3.1 |
| Base de données | PostgreSQL | 15 |
| Moteur de templates | Twig | 3.0 |
| Serveur web | Nginx | 1.25 |
| Conteneurisation | Docker | 26+ |
| Versioning | Git + GitHub | — |
| CI/CD | GitHub Actions | — |

## 1.3 Architecture MVC

L'application respecte le design pattern MVC via Symfony :
- **Model** : Entités Doctrine (User, Article, Exercise, Bilan, Emotion…)
- **View** : Templates Twig dans `templates/`
- **Controller** : Contrôleurs Symfony dans `src/Controller/`

---

# 2. PLAN DE DÉPLOIEMENT

## 2.1 Architecture globale

L'architecture cible pour la production s'appuie sur une infrastructure hébergée sur un VPS (Virtual Private Server) OVH ou équivalent, avec une séparation claire entre les responsabilités :

```
Internet
    │
    ▼
[Cloudflare CDN + WAF]
    │
    ▼
[Serveur VPS Ubuntu 22.04 LTS]
    ├── [Nginx — Reverse proxy + SSL termination]
    │       └── Port 443 (HTTPS) → Port 80 interne
    │
    ├── [PHP-FPM 8.2 — Application Symfony]
    │       └── Socket Unix / Port 9000
    │
    └── [PostgreSQL 15 — Base de données]
            └── Port 5432 (accès local uniquement)
```

**Caractéristiques** :
- SSL/TLS via **Let's Encrypt** (renouvellement automatique Certbot)
- Tout le trafic passe par **HTTPS** (HTTP redirigé vers HTTPS)
- PostgreSQL **non exposé** à Internet (accès uniquement via localhost)
- Cloudflare comme **WAF** (Web Application Firewall) et CDN pour les assets statiques

## 2.2 Description des environnements

### 2.2.1 Environnement de Développement (LOCAL)

**Objectif** : Développement quotidien, expérimentation libre.

| Paramètre | Valeur |
|-----------|--------|
| Hôte | Poste développeur (Windows 11) |
| Stack | WAMP64 (Apache/PHP 8.2/MySQL) ou Docker Compose |
| URL | http://localhost:8080 |
| BDD | PostgreSQL local (port 5433 via Docker) |
| APP_ENV | `dev` |
| Debug | Activé (Symfony Profiler, Xdebug) |
| Emails | MailHog (capture locale, port 8025) |

**Démarrage avec Docker** :
```bash
docker compose up -d
# Application : http://localhost:8080
# Adminer BDD : http://localhost:8081
# MailHog : http://localhost:8025
```

**Démarrage sans Docker (WAMP)** :
```bash
php bin/console server:start  # Symfony CLI
# Ou : php -S localhost:8000 -t public/
```

### 2.2.2 Environnement de Staging (PRÉ-PRODUCTION)

**Objectif** : Validation des nouvelles fonctionnalités avant mise en production. Recette client.

| Paramètre | Valeur |
|-----------|--------|
| Hôte | VPS OVH 2 vCPU / 4 Go RAM |
| URL | https://staging.cesizen.fr |
| BDD | PostgreSQL 15 (instance dédiée staging) |
| APP_ENV | `prod` (configuration identique à la prod) |
| Debug | Désactivé |
| Déclencheur | Push sur branche `develop` via GitHub Actions |
| Données | Jeu de données de test (fixtures) |

**Politique** :
- Déploiement **automatique** à chaque push sur `develop`
- Accès restreint (authentification HTTP Basic ou VPN)
- Base de données remise à zéro périodiquement avec données de test

### 2.2.3 Environnement de Production (PROD)

**Objectif** : Exploitation opérationnelle pour les utilisateurs finaux.

| Paramètre | Valeur |
|-----------|--------|
| Hôte | VPS OVH 4 vCPU / 8 Go RAM / SSD 80 Go |
| URL | https://cesizen.fr |
| BDD | PostgreSQL 15 (sauvegardes quotidiennes) |
| APP_ENV | `prod` |
| Debug | Désactivé (erreurs loguées, jamais affichées) |
| Déclencheur | Tag Git `v*.*.*` via GitHub Actions |
| SSL | Let's Encrypt (renouvellement auto) |
| Monitoring | UptimeRobot + logs Nginx |

**Stratégie de déploiement** :
- Déploiement **sans coupure de service** via symlink de releases
- Rollback immédiat possible en modifiant le symlink `current`
- Conserve les 5 dernières releases
- Sauvegarde automatique de la BDD avant chaque migration

## 2.3 Ressources nécessaires

### 2.3.1 Ressources humaines

| Rôle | Responsabilité |
|------|----------------|
| Développeur fullstack | Développement, correction de bugs |
| DevOps / Admin sys | Infrastructure, sauvegardes, monitoring |
| Product Owner | Validation fonctionnelle, recette |

### 2.3.2 Ressources matérielles et logicielles

| Ressource | Coût estimé / mois |
|-----------|-------------------|
| VPS Production (OVH VPS Value) | ~7€ |
| VPS Staging (OVH VPS Starter) | ~4€ |
| Domaine cesizen.fr | ~1€ (amortissement annuel) |
| SSL Let's Encrypt | Gratuit |
| Cloudflare (plan Free) | Gratuit |
| GitHub (plan Free) | Gratuit |
| **Total mensuel** | **~12€/mois** |

### 2.3.3 Logiciels et outils

| Outil | Usage | Licence |
|-------|-------|---------|
| Symfony 7.1 | Framework PHP | MIT |
| PostgreSQL 15 | Base de données | PostgreSQL License |
| Nginx 1.25 | Serveur web | BSD |
| Docker 26 | Conteneurisation | Apache 2.0 |
| GitHub Actions | CI/CD | Inclus GitHub |
| UptimeRobot | Monitoring | Freemium |

## 2.4 Versioning — Git & GitHub

### 2.4.1 Outil de versioning retenu : Git + GitHub

**Git** est l'outil de versioning distribué utilisé pour la gestion du code source. **GitHub** héberge le dépôt distant avec les fonctionnalités collaboratives (Issues, Projects, Pull Requests, Actions).

- **Dépôt** : https://github.com/ErwanLeFevre/CesiZen
- **Visibilité** : Privé (code propriétaire)

### 2.4.2 Stratégie de branches (GitFlow simplifié)

```
main          ──●──────────────────●──── (Production — tags v*.*.*)
               ↑                    ↑
develop       ──●──●──●──●──────────●──── (Staging — CI auto)
                   ↑     ↑
feature/xxx        ●──●   (Feature branches)
fix/yyy                   ●──●  (Hotfix branches)
```

| Branche | Rôle | Déploiement |
|---------|------|-------------|
| `main` | Code stable en production | Auto via tag `v*.*.*` |
| `develop` | Intégration des features | Auto vers staging |
| `feature/nom` | Développement d'une fonctionnalité | Aucun |
| `fix/nom` | Correction de bug | Vers develop puis main |
| `hotfix/nom` | Correction urgente production | Directement vers main + develop |

### 2.4.3 Convention de commits (Conventional Commits)

```
<type>(<scope>): <description courte>

[Corps optionnel]

[Footer optionnel — références issues]
```

| Type | Usage |
|------|-------|
| `feat` | Nouvelle fonctionnalité |
| `fix` | Correction de bug |
| `security` | Correctif de sécurité |
| `docs` | Documentation |
| `refactor` | Refactoring sans changement fonctionnel |
| `test` | Ajout/modification de tests |
| `chore` | Tâches de maintenance (dépendances, CI…) |

**Exemples** :
```
feat(bilan): ajouter le filtre par période sur l'historique des bilans
fix(auth): corriger la redirection après connexion administrateur
security(session): renforcer les cookies avec attribut Secure et HttpOnly
```

### 2.4.4 Tags et versionnage sémantique (SemVer)

Format : `vMAJEUR.MINEUR.PATCH`

- **MAJEUR** : Changement incompatible (refonte architecture, breaking change API)
- **MINEUR** : Nouvelle fonctionnalité rétrocompatible
- **PATCH** : Correction de bug

```bash
# Créer un tag de release
git tag -a v2.6.0 -m "feat: ajout module tracker d'émotions"
git push origin v2.6.0
```

Versions existantes : v2.0 (CesiZen V2), v2.5, v2.6 (actuellement en production)

## 2.5 Intégration continue et déploiement automatisé (CI/CD)

### 2.5.1 Outil retenu : GitHub Actions

GitHub Actions a été choisi pour les raisons suivantes :
- **Intégration native** avec le dépôt GitHub
- **Gratuit** pour les projets publics, 2000 min/mois pour projets privés
- **Marketplace** avec des milliers d'actions réutilisables
- **Pas d'infrastructure supplémentaire** à maintenir

### 2.5.2 Pipeline CI — Tests & Qualité (`.github/workflows/ci.yml`)

Déclenché à chaque push ou Pull Request :

```
Checkout code
     │
     ▼
Setup PHP 8.2/8.3
     │
     ▼
Composer install
     │
     ├──────────────────────────────────┐
     ▼                                  ▼
[JOB: tests]                     [JOB: security]
  • Démarrage PostgreSQL test       • composer audit
  • Migrations BDD test             • symfony security:check
  • Fixtures test
  • php bin/phpunit                [JOB: code-quality]
  • Couverture de code               • lint:container
                                     • lint:twig
                                     • lint:yaml
```

**Étapes détaillées** :

| Étape | Description | Condition d'échec |
|-------|-------------|-------------------|
| Validation `composer.json` | Vérifie la cohérence du manifeste | Toujours |
| Installation dépendances | `composer install --prefer-dist` | Toujours |
| Migration BDD (test) | Crée le schéma en environnement test | Toujours |
| Tests PHPUnit | Exécute la suite de tests | Si tests échouent |
| Audit sécurité | `composer audit` — CVE dans dépendances | Si CVE critique |
| Lint Twig | Valide la syntaxe des templates | Si erreur de syntaxe |
| Lint YAML | Valide les fichiers de configuration | Si YAML invalide |

### 2.5.3 Pipeline CD — Déploiement (`.github/workflows/cd.yml`)

**Déploiement Staging** (push sur `main`) :
```
Build production (composer --no-dev)
     │
     ▼
Cache Symfony prod (cache:warmup)
     │
     ▼
Création archive .tar.gz
     │
     ▼
Transfert SSH → serveur staging
     │
     ▼
Décompression + lien symlink
     │
     ▼
Migrations BDD
     │
     ▼
Activation release (ln -sfn)
     │
     ▼
Rechargement PHP-FPM
     │
     ▼
Nettoyage (garder 5 releases)
```

**Déploiement Production** (tag `v*.*.*`) :
- Même pipeline + étape de **maintenance** (page 503 temporaire)
- Création automatique de **Release GitHub** avec notes de changements
- Notification Slack de l'équipe

### 2.5.4 Secrets GitHub configurés

| Secret | Description |
|--------|-------------|
| `APP_SECRET` | Clé secrète Symfony (32 chars) |
| `DATABASE_URL` | URL de connexion BDD production |
| `STAGING_HOST` | IP/hostname du serveur staging |
| `STAGING_USER` | Utilisateur SSH staging |
| `STAGING_SSH_KEY` | Clé privée SSH (RSA/Ed25519) |
| `PROD_HOST` | IP/hostname du serveur production |
| `PROD_USER` | Utilisateur SSH production |
| `PROD_SSH_KEY` | Clé privée SSH production |
| `SLACK_WEBHOOK_URL` | Webhook pour notifications |

## 2.6 Configuration de l'environnement de démonstration

L'environnement **local Docker** est configuré et opérationnel pour la démonstration :

```bash
# Démarrage de l'environnement complet
docker compose up -d

# Initialisation de la base de données
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction

# Vérification du statut
docker compose ps
```

**Services disponibles** :
- Application : http://localhost:8080
- Interface BDD Adminer : http://localhost:8081
- MailHog (emails dev) : http://localhost:8025

---

# 3. PLAN DE MAINTENANCE

## 3.1 Outil de gestion des évolutions — GitHub Issues & Projects

### 3.1.1 Outil retenu : GitHub Issues + GitHub Projects

**GitHub Issues** a été choisi comme outil de ticketing car :
- **Intégré nativement** au dépôt GitHub (pas d'outil tiers à configurer)
- **Gratuit** et accessible à tous les acteurs du projet
- **Traçabilité** directe entre tickets et commits/PRs
- **Automatisations** via GitHub Actions (fermeture auto des issues, assignation)

### 3.1.2 Configuration des labels

| Label | Couleur | Usage |
|-------|---------|-------|
| `bug` | 🔴 Rouge | Anomalie/dysfonctionnement |
| `enhancement` | 🔵 Bleu | Nouvelle fonctionnalité |
| `security` | 🟣 Violet | Vulnérabilité ou incident de sécurité |
| `priority: critical` | 🔴 Rouge foncé | Traitement immédiat |
| `priority: high` | 🟠 Orange | Traitement sous 24h |
| `priority: medium` | 🟡 Jaune | Traitement sous 1 semaine |
| `priority: low` | 🟢 Vert | Traitement planifié |
| `status: in-progress` | 🔵 Cyan | En cours de traitement |
| `status: review` | 🟣 Mauve | En attente de revue |
| `status: blocked` | ⚫ Noir | Bloqué, en attente |
| `module: auth` | — | Authentification |
| `module: bilan` | — | Diagnostic de stress |
| `module: articles` | — | Module informations |
| `module: tracker` | — | Tracker d'émotions |
| `module: admin` | — | Back-office admin |
| `rgpd` | 🟢 Vert foncé | Conformité RGPD |

### 3.1.3 Templates de tickets configurés

Trois templates sont disponibles dans `.github/ISSUE_TEMPLATE/` :
1. **Bug report** (`bug_report.md`) — Pour signaler les anomalies
2. **Feature request** (`feature_request.md`) — Pour proposer des évolutions
3. **Security report** (`security_report.md`) — Pour les incidents de sécurité

### 3.1.4 GitHub Projects — Tableau Kanban

Un **tableau de projet GitHub Projects** organise le backlog :

```
📋 BACKLOG  →  🔄 EN COURS  →  👁️ REVUE  →  🧪 TEST  →  ✅ TERMINÉ
    │               │               │              │           │
  Issues          Issues          PRs créées    Validation   Fermé
  priorisées    assignées        en attente     QA/client   + documenté
```

**Colonnes du tableau** :

| Colonne | Description | Limite WIP |
|---------|-------------|------------|
| Backlog | Issues non planifiées, triées par priorité | — |
| Sprint courant | Issues planifiées pour la semaine | 10 max |
| En cours | Issues en développement actif | 3 max |
| En revue | Pull Request soumise, attente review | — |
| En test | Déployé en staging, validation client | — |
| Terminé | Validé et déployé en production | — |

## 3.2 Organisation et méthodologie de gestion des anomalies

### 3.2.1 Processus de signalement

```
Utilisateur/Client détecte un problème
          │
          ▼
    Ouvre une GitHub Issue
    (template Bug Report)
          │
          ▼
    Triage automatique (label "triage")
          │
          ▼
    Revue par le responsable technique (< 4h)
          │
    ┌─────┴─────┐
    ▼           ▼
 Valider     Rejeter (doublon,
 l'issue     comportement normal)
    │
    ▼
 Attribution sévérité + assignation développeur
```

### 3.2.2 Catégorisation des incidents (SLA)

Conformément aux exigences du Ministère :

| Sévérité | Définition | Délai prise en compte | Délai correction |
|----------|-----------|----------------------|-----------------|
| **🔴 Bloquant critique** | Service totalement inaccessible, aucun contournement | **1h ouvrée** | **3h ouvrées** |
| **🟠 Bloquant fort** | Service inopérant, contournement difficile | **2h ouvrées** | **6h ouvrées** |
| **🟡 Majeur** | Fonctionnalité principale dégradée | **7h ouvrées** | **16h ouvrées** |
| **🟢 Mineur** | Altération mineure, service opérationnel | **1 jour ouvré** | **40h ouvrées** |

### 3.2.3 Workflow de résolution

```
1. DÉTECTION      Issue GitHub ouverte (client/monitoring/auto)
         │
         ▼
2. TRIAGE         < 4h — Validation, sévérité, assignation
         │
         ▼
3. DIAGNOSTIC     Analyse de la cause racine, estimation effort
         │
         ▼
4. DÉVELOPPEMENT  Branche fix/nom-du-bug créée depuis develop
         │         Tests unitaires ajoutés
         ▼
5. REVUE CODE     Pull Request ouverte → code review par pair
         │         Tests CI verts obligatoires
         ▼
6. VALIDATION     Déploiement staging → validation prestataire
         │         (+ validation client pour anomalies majeures)
         ▼
7. PRODUCTION     Merge dans main → tag → déploiement automatique
         │
         ▼
8. CLÔTURE        Issue fermée + commentaire de résolution
                  Mise à jour du changelog
```

### 3.2.4 Communication client

| Événement | Communication | Délai |
|-----------|---------------|-------|
| Incident bloquant détecté | Email + notification Slack | Immédiat |
| Prise en compte | Commentaire GitHub Issue | Selon SLA |
| Mise en correction | Mise à jour statut issue | En temps réel |
| Résolution | Email de clôture + note de release | À la livraison |

## 3.3 Garanties d'évolutivité — Veille technologique

### 3.3.1 Pourquoi la veille technologique ?

L'application CESIZen dépend de technologies évoluant rapidement. Sans veille, on risque :
- **Failles de sécurité** non corrigées dans les dépendances
- **Obsolescence** du framework (fin de support Symfony 7.1 : Nov 2025)
- **Compatibilité PHP** (PHP 8.2 supporté jusqu'à déc 2026)
- **Nouvelles fonctionnalités** concurrentes non intégrées

### 3.3.2 Sources de veille

| Source | Fréquence | Type d'information |
|--------|-----------|-------------------|
| **symfony.com/blog** | Hebdomadaire | Releases, failles de sécurité, roadmap |
| **security.symfony.com** | En temps réel | Advisories de sécurité Symfony |
| **php.net/releases/** | Mensuelle | Versions PHP, correctifs |
| **github.com/advisories** | Quotidienne | CVE sur toutes les dépendances |
| **ANSSI** (anssi.gouv.fr) | Hebdomadaire | Bulletins de sécurité gouvernementaux |
| **OWASP** (owasp.org) | Trimestrielle | Top 10, guides de sécurité |
| **newsletter PHPWeekly** | Hebdomadaire | Actualité PHP/Symfony |
| **Stack Overflow** / Reddit r/PHP | Quotidienne | Tendances, problèmes courants |

### 3.3.3 Outils de veille automatisée

| Outil | Usage | Configuration |
|-------|-------|---------------|
| **`composer audit`** (CI) | Détecte les CVE dans les dépendances | Exécuté à chaque CI |
| **Dependabot** (GitHub) | PR automatiques pour MAJ dépendances | Configuré dans `.github/dependabot.yml` |
| **UptimeRobot** | Monitoring disponibilité + alertes | Vérifie toutes les 5 min |
| **GitHub Security Alerts** | Alertes CVE sur les dépendances | Activé sur le dépôt |

### 3.3.4 Processus d'intégration des évolutions

```
DÉTECTION d'une nouveauté/mise à jour
          │
          ▼
    ÉVALUATION (impact, compatibilité, risque)
          │
          ▼
    TESTS sur branche feature/upgrade-xxx
    (environnement dev + tests de non-régression)
          │
          ▼
    VALIDATION en staging
          │
          ▼
    DÉPLOIEMENT en production (tag de version)
          │
          ▼
    DOCUMENTATION mise à jour
```

### 3.3.5 Planning de maintenance préventive

| Fréquence | Action |
|-----------|--------|
| **Quotidienne** | Vérification monitoring (UptimeRobot) |
| **Hebdomadaire** | Revue des alertes Dependabot et GitHub Security |
| **Mensuelle** | Mise à jour des dépendances mineures (patch) |
| **Trimestrielle** | Mise à jour des dépendances majeures (minor) + tests complets |
| **Semestrielle** | Revue de l'architecture, évaluation nouvelles technologies |
| **Annuelle** | Audit de sécurité complet, mise à jour PHP/Symfony |

---

# 4. PLAN DE SÉCURISATION

## 4.1 Analyse des vulnérabilités et risques

L'application CESIZen traite des **données de santé mentale** — données sensibles au sens du RGPD. Elle est simulée comme portée par le Ministère de la Santé, ce qui en fait une cible privilégiée pour des attaques.

L'analyse est basée sur le **référentiel OWASP Top 10 (2021)** et les spécificités de l'architecture Symfony/PostgreSQL.

### 4.1.1 Identification des surfaces d'attaque

| Surface | Description |
|---------|-------------|
| **Authentification** | Formulaire de connexion, sessions, remember me |
| **Formulaires** | Inscription, bilan, administration, CRUD |
| **API interne** | Endpoint AJAX `/bilan/submit` |
| **Admin panel** | `/admin/*` — accès à toutes les données |
| **Base de données** | PostgreSQL — données personnelles et médicales |
| **Dépendances** | Packages Composer tiers |
| **Infrastructure** | Serveur web, SSH, configuration système |

## 4.2 Matrice de risques et criticités

Pour chaque risque, la criticité est calculée selon la formule :
**Criticité = Probabilité × Impact** (échelle 1-5 × 1-5 → score 1-25)

| # | Vulnérabilité | OWASP | Probabilité | Impact | **Criticité** | Statut |
|---|--------------|-------|-------------|--------|--------------|--------|
| V1 | Injection SQL via formulaires | A03 | 2 | 5 | **10** | ✅ Corrigé (Doctrine ORM) |
| V2 | Authentification faible (pas de limite tentatives) | A07 | 4 | 4 | **16** | ✅ Corrigé (max_login_attempts) |
| V3 | Sessions non sécurisées | A07 | 3 | 4 | **12** | ✅ Corrigé (cookie secure/httponly) |
| V4 | XSS (Cross-Site Scripting) | A03 | 3 | 4 | **12** | ✅ Corrigé (Twig auto-escape) |
| V5 | CSRF (Cross-Site Request Forgery) | A01 | 3 | 4 | **12** | ✅ Corrigé (Symfony CSRF) |
| V6 | Exposition d'informations sensibles | A02 | 3 | 3 | **9** | ✅ Corrigé (headers sécurité) |
| V7 | Composants vulnérables (dépendances) | A06 | 3 | 4 | **12** | ✅ Corrigé (composer audit CI) |
| V8 | Broken Access Control (IDOR) | A01 | 3 | 5 | **15** | ✅ Corrigé (access_control Symfony) |
| V9 | Données personnelles non chiffrées | A02 | 2 | 5 | **10** | ✅ Corrigé (HTTPS + bcrypt passwords) |
| V10 | Absence de logs de sécurité | A09 | 4 | 3 | **12** | ⚠️ Partiel (logs Symfony activés) |
| V11 | Déni de service (DoS/DDoS) | A04 | 3 | 5 | **15** | ⚠️ Partiel (Cloudflare WAF) |
| V12 | Configuration serveur exposée | A05 | 2 | 3 | **6** | ✅ Corrigé (Nginx masque Server header) |
| V13 | Fuite de secrets dans le code (.env) | A02 | 2 | 5 | **10** | ✅ Corrigé (.gitignore + .env.example) |
| V14 | Brute force mot de passe admin | A07 | 4 | 5 | **20** | ✅ Corrigé (rate limiting auth) |
| V15 | Injection de commandes OS | A03 | 1 | 5 | **5** | ✅ Non applicable (aucun exec OS) |

**Légende criticité** :
- 🔴 **Critique** (20-25) : Action immédiate requise
- 🟠 **Haute** (15-19) : Correction prioritaire
- 🟡 **Moyenne** (10-14) : Correction planifiée
- 🟢 **Faible** (1-9) : Surveillance

## 4.3 Actions correctives et préventives

### V1 — Injection SQL (Criticité : 10)

**Risque** : Un attaquant pourrait manipuler les requêtes SQL pour accéder à des données non autorisées ou corrompre la base.

**Actions mises en œuvre** :
- ✅ **Doctrine ORM** : Toutes les requêtes utilisent des requêtes préparées avec paramètres bindés. Aucun SQL brut construit par concaténation de chaînes.
- ✅ Validation des données côté serveur via `symfony/validator`
- ✅ Utilisation de `QueryBuilder` pour les requêtes dynamiques

```php
// ✅ CORRECT — Paramètre bindé
$qb->where('u.email = :email')->setParameter('email', $email);

// ❌ INCORRECT — Jamais fait dans le projet
$qb->where("u.email = '$email'");
```

### V2 & V14 — Authentification faible / Brute force (Criticité : 16/20)

**Risque** : Attaque par dictionnaire ou force brute sur les comptes utilisateurs, notamment le compte admin.

**Actions mises en œuvre** :
- ✅ `max_login_attempts: 5` dans `security.yaml` (blocage après 5 tentatives)
- ✅ Mots de passe hachés avec **bcrypt/Argon2** via `symfony/password-hasher`
- ✅ Protection CSRF sur le formulaire de login (`enable_csrf: true`)
- ⚠️ Recommandé : Ajout d'un CAPTCHA (reCAPTCHA v3) sur le formulaire d'inscription

### V3 — Sessions non sécurisées (Criticité : 12)

**Actions mises en œuvre** :
- ✅ `cookie_secure: auto` — Cookie uniquement en HTTPS en production
- ✅ `cookie_httponly: true` — Inaccessible via JavaScript (protection XSS)
- ✅ `cookie_samesite: lax` — Protection contre CSRF cross-site
- ✅ `gc_maxlifetime: 3600` — Session expirée après 1h d'inactivité
- ✅ `invalidate_session: true` à la déconnexion

### V4 — XSS Cross-Site Scripting (Criticité : 12)

**Actions mises en œuvre** :
- ✅ **Twig auto-escape activé** par défaut — toutes les variables affichées sont échappées HTML automatiquement
- ✅ En-tête `Content-Security-Policy` (CSP) configuré via `SecurityHeadersSubscriber`
- ✅ En-tête `X-XSS-Protection: 1; mode=block` activé

### V5 — CSRF (Criticité : 12)

**Actions mises en œuvre** :
- ✅ Protection CSRF activée globalement (`csrf_protection: true`)
- ✅ Token CSRF sur tous les formulaires Symfony (automatique)
- ✅ En-tête `SameSite: Lax` sur les cookies

### V6 — Exposition d'informations (Criticité : 9)

**Actions mises en œuvre** :
- ✅ En-têtes `X-Frame-Options: SAMEORIGIN`
- ✅ En-tête `X-Content-Type-Options: nosniff`
- ✅ Suppression des en-têtes `Server` et `X-Powered-By` (Nginx + PHP-FPM)
- ✅ `APP_ENV=prod` désactive le mode debug en production
- ✅ Erreurs loguées mais jamais affichées aux utilisateurs

### V7 — Composants vulnérables (Criticité : 12)

**Actions mises en œuvre** :
- ✅ `composer audit` exécuté à chaque pipeline CI
- ✅ **Dependabot** configuré pour les Pull Requests automatiques de mises à jour
- ✅ GitHub Security Alerts activé sur le dépôt

### V8 — Broken Access Control (Criticité : 15)

**Actions mises en œuvre** :
- ✅ `access_control` dans `security.yaml` : `/admin` → `ROLE_ADMIN`, `/bilan` → `ROLE_USER`
- ✅ Vérification `$this->denyAccessUnlessGranted()` dans les contrôleurs
- ✅ Isolation des données utilisateurs : chaque utilisateur ne voit que ses propres bilans/favoris (filtres par User en repository)

### V9 — Données non chiffrées (Criticité : 10)

**Actions mises en œuvre** :
- ✅ **HTTPS** obligatoire en production (Let's Encrypt + HSTS)
- ✅ Mots de passe hashés (bcrypt/Argon2, jamais en clair)
- ✅ PostgreSQL — chiffrement au niveau colonne pour les données sensibles futures
- ✅ `.env.local` exclu du contrôle de version (`.gitignore`)

### V10 — Logs de sécurité insuffisants (Criticité : 12)

**Actions en cours** :
- ✅ Logs Symfony activés (Monolog)
- ✅ Logs Nginx des accès et erreurs
- ⚠️ À améliorer : Centralisation des logs (ELK Stack ou Papertrail)
- ⚠️ À améliorer : Alertes sur les événements suspects (trop de 401, 403)

### V11 — DoS/DDoS (Criticité : 15)

**Actions mises en œuvre** :
- ✅ **Cloudflare** comme WAF et anti-DDoS (plan gratuit)
- ✅ `client_max_body_size 10M` dans Nginx (limite taille requêtes)
- ✅ `fastcgi_read_timeout 60s` (limite durée requêtes PHP)
- ⚠️ À améliorer : Rate limiting Nginx sur les endpoints API

## 4.4 Gestion de crise en cas d'attaques

### 4.4.1 Niveaux d'escalade

```
NIVEAU 1 — Alerte automatique (monitoring)
    │  UptimeRobot, GitHub Security Alerts, logs anormaux
    │  → Notification email + Slack au développeur
    │
    ▼
NIVEAU 2 — Incident confirmé (développeur)
    │  Analyse de l'incident, évaluation de l'impact
    │  → Activation des mesures d'urgence si nécessaire
    │  → Notification du responsable technique
    │
    ▼
NIVEAU 3 — Incident critique (direction)
    │  Impact sur les utilisateurs, fuite de données potentielle
    │  → Notification du DPO (Délégué à la Protection des Données)
    │  → Notification du responsable légal / commanditaire
    │
    ▼
NIVEAU 4 — Crise majeure (cellule de crise)
       Fuite de données confirmée, service indisponible > 1h
       → Notification de la CNIL (72h réglementaires)
       → Communication aux utilisateurs concernés
       → Intervention prestataire sécurité externe
```

### 4.4.2 Procédure de réponse aux incidents

**Phase 1 : CONTAINMENT (0–30 minutes)**
1. Identifier et isoler les systèmes compromis
2. Activer la page de maintenance si nécessaire
3. Révoquer les tokens/sessions compromis
4. Bloquer les IPs malveillantes (Cloudflare Rules)
5. Couper l'accès au service si nécessaire

**Phase 2 : INVESTIGATION (30 min – 4h)**
1. Analyser les logs Nginx, PHP, PostgreSQL
2. Identifier le vecteur d'attaque
3. Évaluer les données potentiellement compromises
4. Documenter la chronologie de l'incident

**Phase 3 : REMÉDIATION (4h – 24h)**
1. Corriger la vulnérabilité exploitée
2. Changer tous les secrets compromis (APP_SECRET, passwords BDD)
3. Réinitialiser les sessions de tous les utilisateurs
4. Déployer le correctif en urgence (tag `hotfix/v*.*.*`)
5. Vérifier l'intégrité des données

**Phase 4 : COMMUNICATION**

| Destinataire | Délai | Contenu |
|-------------|-------|---------|
| Équipe technique interne | Immédiat | Nature de l'incident, actions en cours |
| Responsable hiérarchique | < 1h | Résumé exécutif, impact estimé |
| CNIL (si fuite données) | < 72h | Formulaire de notification obligatoire |
| Utilisateurs concernés | < 1 semaine | Email explicatif, actions à prendre |

**Phase 5 : POST-INCIDENT**
1. Rapport d'incident complet (cause, impact, timeline, actions)
2. Mise à jour du plan de sécurisation
3. Renforcement des contrôles pour éviter la récurrence
4. Réunion post-mortem sans blâme (blameless post-mortem)

### 4.4.3 Contacts d'urgence

| Rôle | Contact | Disponibilité |
|------|---------|---------------|
| Développeur principal | lefevreerwan2@gmail.com | 9h–18h ouvrés |
| Hébergeur (OVH) | Support technique OVH | 24h/7j |
| CNIL | notifications@cnil.fr | Notification légale 72h |
| Cloudflare | Dashboard + support | 24h/7j |

## 4.5 Données personnelles et RGPD

### 4.5.1 Données collectées et base légale

| Donnée | Nature | Base légale | Conservation |
|--------|--------|-------------|-------------|
| Email | Identificateur de compte | Consentement (inscription) | Durée du compte + 1 an |
| Mot de passe (hashé) | Authentification | Intérêt légitime | Durée du compte |
| Date de création compte | Traçabilité | Intérêt légitime | Durée du compte + 1 an |
| Résultats diagnostics stress | Données de santé (sensibles) | Consentement explicite | 2 ans |
| Journal d'émotions | Données de santé (sensibles) | Consentement explicite | Durée compte |
| Articles/exercices favoris | Préférences | Consentement | Durée du compte |

### 4.5.2 Mesures de conformité RGPD mises en œuvre

**Principe de minimisation** :
- Seules les données strictement nécessaires sont collectées
- Pas de tracking tiers (Google Analytics, Facebook Pixel)
- Aucun transfert de données hors UE

**Droits des utilisateurs** :
- ✅ **Droit d'accès** : L'utilisateur voit ses données dans son profil
- ✅ **Droit de rectification** : Modification possible depuis le profil
- ✅ **Droit à l'effacement** : Suppression de compte par l'admin (module déjà implémenté)
- ✅ **Droit à la portabilité** : À implémenter (export JSON des bilans)
- ✅ **Droit d'opposition** : Désactivation de compte

**Sécurité technique** :
- ✅ Mots de passe hashés (Argon2id via symfony/password-hasher)
- ✅ HTTPS obligatoire (chiffrement en transit)
- ✅ Sessions invalidées à la déconnexion
- ✅ Accès BDD restreint (pas d'accès direct depuis Internet)
- ✅ Logs d'accès conservés (traçabilité)

**Gouvernance** :
- ✅ Mentions légales et politique de confidentialité à ajouter dans les pages informations
- ✅ Consentement RGPD explicite à la création de compte (cases à cocher)
- ✅ DPO désigné (Délégué à la Protection des Données)

### 4.5.3 Registre des traitements (extrait)

| Traitement | Finalité | Responsable | Destinataires |
|-----------|---------|-------------|--------------|
| Gestion des comptes | Authentification | Prestataire | Administrateur |
| Bilan de stress | Diagnostic santé mentale | Utilisateur | Utilisateur seul |
| Journal d'émotions | Suivi émotionnel personnel | Utilisateur | Utilisateur seul |
| Logs serveur | Sécurité et diagnostic | Administrateur | Équipe technique |

## 4.6 Bonnes pratiques de développement

### 4.6.1 Structure du code

- **Architecture MVC** respectée via Symfony : séparation claire Model/View/Controller
- **Namespaces** PSR-4 : `App\Controller`, `App\Entity`, `App\Service`, `App\Repository`
- **Services** métier isolés dans `src/Service/` (BilanService, FavorisService)
- **Repositories** dédiés pour les requêtes BDD complexes
- **EventSubscriber** pour les comportements transversaux (en-têtes sécurité)

### 4.6.2 Qualité de code

- **Typage strict** : `declare(strict_types=1)` dans tous les fichiers PHP
- **Types PHP 8.2** : types de retour, types de propriétés, types d'arguments
- **Migrations Doctrine** : toutes les modifications BDD versionnées (`migrations/`)
- **Fixtures** : données de test reproductibles (`DataFixtures/`)
- **Validation** : contraintes Symfony Validator sur les entités et formulaires

### 4.6.3 Sécurité dans le code

- **Pas de SQL brut** : Doctrine ORM/QueryBuilder uniquement
- **Pas de `eval()`** ni d'exécution de commandes OS
- **Pas de secrets** dans le code source (variables d'environnement)
- **Pas de `var_dump()` ou `dd()`** en production
- **CSRF** sur tous les formulaires (automatique Symfony)
- **XSS** : Twig échappe automatiquement toutes les variables

### 4.6.4 Conventions Git et documentation

- **Conventional Commits** : messages de commit standardisés
- **Pull Request template** : checklist de sécurité à chaque PR
- **Code review** : obligatoire avant merge sur `main`
- **Changelog** : maintenu à chaque release (`CHANGELOG.md`)
- **README** : guide d'installation et de démarrage

### 4.6.5 Tests

- **Tests fonctionnels** : Symfony WebTestCase pour les contrôleurs
- **Tests de non-régression** : Exécutés automatiquement en CI avant déploiement
- **Vérification de syntaxe** : `lint:twig`, `lint:yaml`, `lint:container` en CI

---

# ANNEXES

## Annexe A — Commandes de démarrage

```bash
# Démarrage environnement de développement Docker
docker compose up -d

# Initialisation BDD
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction

# Vérification de la sécurité des dépendances
composer audit

# Exécution des tests
php bin/phpunit

# Lint des templates
php bin/console lint:twig templates/
php bin/console lint:yaml config/
php bin/console lint:container
```

## Annexe B — Variables d'environnement

Se référer au fichier `.env.example` pour la liste complète des variables de configuration.

## Annexe C — Architecture de fichiers

```
cesizen/
├── .github/
│   ├── workflows/
│   │   ├── ci.yml          ← Pipeline CI (tests, qualité, sécurité)
│   │   └── cd.yml          ← Pipeline CD (staging, production)
│   ├── ISSUE_TEMPLATE/
│   │   ├── bug_report.md
│   │   ├── feature_request.md
│   │   └── security_report.md
│   └── pull_request_template.md
├── .docker/
│   └── nginx/
│       └── default.conf    ← Configuration Nginx sécurisée
├── src/
│   ├── Controller/         ← Contrôleurs Symfony
│   ├── Entity/             ← Entités Doctrine
│   ├── Repository/         ← Requêtes BDD
│   ├── Service/            ← Logique métier
│   ├── EventSubscriber/
│   │   └── SecurityHeadersSubscriber.php ← En-têtes HTTP sécurité
│   └── Form/               ← Formulaires Symfony
├── tests/
│   └── Controller/
│       └── HomeControllerTest.php
├── config/
│   └── packages/
│       ├── security.yaml   ← Auth, sessions, access_control
│       └── framework.yaml  ← CSRF, sessions sécurisées
├── docker-compose.yml      ← Environnement développement
├── docker-compose.prod.yml ← Environnement production
├── Dockerfile              ← Image PHP 8.2 production
├── phpunit.xml.dist        ← Configuration tests
└── .env.example            ← Template variables d'environnement
```

---

*Document rédigé dans le cadre du Bloc 3 — Déployer et sécuriser les applications informatiques*  
*Projet CESIZen — CDA 2023-2024*  
*Erwan Lefèvre — lefevreerwan2@gmail.com*
