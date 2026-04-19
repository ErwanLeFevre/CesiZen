# 🔄 Guide de migration – CESIZen v2

## Fichiers à mettre à jour

### 📁 src/Entity/ — Remplacer entièrement
| Fichier | Action |
|---------|--------|
| `User.php` | ✅ Remplacer |
| `Category.php` | ✅ Remplacer |
| `Article.php` | ✅ Remplacer |
| `Exercise.php` | ✅ Remplacer |
| `StressAssessment.php` | 🗑️ **Supprimer** |
| `Role.php` | ➕ Nouveau |
| `Favoris.php` | ➕ Nouveau |
| `ArticlesFavoris.php` | ➕ Nouveau |
| `ExerciceFavoris.php` | ➕ Nouveau |
| `MiseDeCote.php` | ➕ Nouveau |
| `ArticlesMiseDeCote.php` | ➕ Nouveau |
| `ExerciceMiseDeCote.php` | ➕ Nouveau |
| `Resultat.php` | ➕ Nouveau |
| `ScoreBilan.php` | ➕ Nouveau |
| `Bilan.php` | ➕ Nouveau |
| `EvenementStressant.php` | ➕ Nouveau |
| `ExerciceFait.php` | ➕ Nouveau |
| `ArticleLu.php` | ➕ Nouveau |

### 📁 src/Repository/ — Remplacer / Ajouter
Copier tous les fichiers du dossier `Repository/` fourni.
Le `StressAssessmentRepository.php` existant peut être supprimé.

### 📁 src/Service/ — Nouveau dossier
```
src/Service/BilanService.php    ← Copier
src/Service/FavorisService.php  ← Copier
```

### 📁 src/Controller/
| Fichier | Action |
|---------|--------|
| `BilanController.php` | ✅ Remplacer |
| `SecurityController.php` | ✅ Remplacer |

### 📁 src/Form/
| Fichier | Action |
|---------|--------|
| `RegistrationFormType.php` | ✅ Remplacer (prenom/nom) |

### 📁 src/DataFixtures/
| Fichier | Action |
|---------|--------|
| `AppFixtures.php` | ✅ Remplacer |

### 📁 templates/bilan/ — Remplacer les 3 fichiers
### 📁 templates/security/register.html.twig — Remplacer

### 📁 migrations/ — Ajouter la nouvelle migration
```
migrations/Version20240601000000.php
```

---

## ⚙️ Commandes à exécuter

### Option A — Avec la migration Doctrine (recommandé en dev)

```bash
# 1. Vider le cache
php bin/console cache:clear

# 2. ⚠️ ATTENTION : supprime toutes les données existantes
#    La migration v2 supprime les anciennes tables et recrée tout
php bin/console doctrine:migrations:migrate

# 3. Recharger les fixtures
php bin/console doctrine:fixtures:load
```

### Option B — Repartir de zéro depuis pgAdmin

Si vous avez déjà exécuté le script `cesizen_db.sql`, la base est déjà
à jour. Il suffit alors de :

```bash
# 1. Marquer la migration comme déjà exécutée (skip)
php bin/console doctrine:migrations:version DoctrineMigrations\\Version20240601000000 --add

# 2. Recharger les fixtures
php bin/console doctrine:fixtures:load
```

---

## ✅ Vérification

Après migration, vérifiez que les routes fonctionnent :

```bash
php bin/console debug:router | grep -E "bilan|favoris|login|register"
```

Connectez-vous avec :
- **Admin** : `admin@cesizen.fr` / `Admin1234!`
- **User** : `marie@exemple.fr` / `User1234!`

Testez le questionnaire bilan complet : `/bilan/questionnaire`

---

## 🐛 Dépannage fréquent

**Erreur "Class App\Entity\StressAssessment not found"**
→ Vérifiez que `StressAssessment.php` est bien supprimé de `src/Entity/`

**Erreur "Column first_name does not exist"**
→ Les champs ont été renommés en `prenom`/`nom`. La migration s'en occupe.

**Erreur "Role ROLE_USER not found"**
→ Les fixtures n'ont pas été chargées. Lancez `doctrine:fixtures:load`.

**Erreur sur le formulaire d'inscription**
→ Vérifiez que `RegistrationFormType.php` a bien été remplacé (champs `prenom`/`nom`).
