# Gestion de projet

> **Compétence CP4** : Contribuer à la gestion d'un projet informatique

Ce document décrit l'organisation, la méthodologie et le suivi du projet Bibliothèque API.

---

## Table des matières

1. [Présentation du projet](#1-présentation-du-projet)
2. [Découpage en phases](#2-découpage-en-phases)
3. [Méthodologie de travail](#3-méthodologie-de-travail)
4. [Gestion de version avec Git](#4-gestion-de-version-avec-git)
5. [Suivi d'avancement](#5-suivi-davancement)
6. [Rétrospective](#6-rétrospective)

---

## 1. Présentation du projet

### 1.1 Contexte

Ce projet est réalisé dans le cadre de la formation CDA (Concepteur Développeur d'Applications). Il sert de preuve pour valider les compétences CP1 et CP4 du référentiel.

### 1.2 Objectifs

Développer une API REST permettant de :
- Gérer une collection de livres personnelle
- Organiser les livres par catégories
- Suivre l'avancement de lecture
- Noter et commenter ses lectures

### 1.3 Contraintes techniques

| Contrainte | Choix |
|------------|-------|
| Langage | PHP 8.4 |
| Framework | Symfony 7.2 |
| Base de données | PostgreSQL 17 |
| ORM | Doctrine |
| Architecture | API REST |

---

## 2. Découpage en phases

### Phase 1 : Initialisation (0.1.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| Création du projet Symfony | ✅ Terminé | `symfony new bibliotheque-api --version="7.2.*"` |
| Initialisation Git | ✅ Terminé | Premier commit |
| Structure documentation | ✅ Terminé | README, CHANGELOG, /docs |

### Phase 2 : Configuration (0.2.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| Installation Doctrine | ✅ Terminé | `composer require symfony/orm-pack` |
| Installation Serializer | ✅ Terminé | `composer require symfony/serializer` |
| Installation Validator | ✅ Terminé | `composer require symfony/validator` |
| Configuration PostgreSQL | ✅ Terminé | DATABASE_URL dans .env.local |

### Phase 3 : Modèle de données (0.3.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| Entité Book | ✅ Terminé | 12 attributs avec validations |
| Entité Category | ✅ Terminé | 3 attributs avec contrainte unique |
| Relation ManyToMany | ✅ Terminé | Table book_category |
| BookRepository | ✅ Terminé | Pagination et filtres |
| CategoryRepository | ✅ Terminé | Recherche par nom |
| Migration | ✅ Terminé | Version20260121172642 |

### Phase 4 : API Catégories (0.4.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| GET /api/categories | ✅ Terminé | Liste triée par nom |
| GET /api/categories/{id} | ✅ Terminé | Détail avec livres associés |
| POST /api/categories | ✅ Terminé | Création avec validation |
| PUT /api/categories/{id} | ✅ Terminé | Modification partielle |
| DELETE /api/categories/{id} | ✅ Terminé | Suppression avec cascade |

### Phase 5 : API Livres (0.5.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| GET /api/books | ✅ Terminé | Liste paginée avec filtres |
| GET /api/books/{id} | ✅ Terminé | Détail complet |
| POST /api/books | ✅ Terminé | Création avec catégories |
| PUT /api/books/{id} | ✅ Terminé | Modification partielle |
| DELETE /api/books/{id} | ✅ Terminé | Suppression |

### Phase 6 : Finalisation (1.0.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| Documentation API | ✅ Terminé | API_DOCUMENTATION.md complet |
| Documentation CP1 | ✅ Terminé | ENVIRONMENT_SETUP.md |
| Documentation CP4 | ✅ Terminé | Ce fichier |
| CHANGELOG | ✅ Terminé | Toutes les versions documentées |

---

## 3. Méthodologie de travail

### 3.1 Approche adoptée

Le projet suit une approche **itérative et incrémentale** :

1. **Itérative** : Chaque phase est développée, testée et validée avant de passer à la suivante
2. **Incrémentale** : Les fonctionnalités sont ajoutées progressivement

### 3.2 Cycle de développement

Pour chaque fonctionnalité :

```
1. Analyse des besoins
   ↓
2. Développement
   ↓
3. Test manuel
   ↓
4. Documentation
   ↓
5. Commit Git
```

### 3.3 Critères de qualité

| Critère | Application |
|---------|-------------|
| Code propre | Respect des conventions Symfony |
| Documentation | Mise à jour à chaque étape |
| Versionnement | Commits atomiques et descriptifs |
| Validation | Test de chaque endpoint |

---

## 4. Gestion de version avec Git

### 4.1 Stratégie de branches

Pour ce projet de formation, une approche simplifiée est adoptée :

- **master** : Branche principale contenant le code stable

### 4.2 Convention de commits

Format : `type: description en français`

| Type | Utilisation |
|------|-------------|
| `feat` | Nouvelle fonctionnalité |
| `fix` | Correction de bug |
| `docs` | Documentation uniquement |
| `refactor` | Refactorisation de code |
| `style` | Formatage, pas de changement de logique |
| `test` | Ajout ou modification de tests |

### 4.3 Historique des commits

| Date | Message | Description |
|------|---------|-------------|
| 2026-01-21 | `feat: initialisation du projet Symfony 7.2` | Création du projet |
| 2026-01-21 | `docs: ajout structure documentation complète` | README, CHANGELOG, /docs |
| 2026-01-21 | `feat: installation Doctrine ORM, Serializer et Validator` | Dépendances |
| 2026-01-21 | `feat: création des entités Book et Category` | Modèle de données |
| 2026-01-21 | `feat: création de la migration initiale` | Tables BDD |
| 2026-01-21 | `feat: création des contrôleurs API` | CRUD complet |
| 2026-01-21 | `docs: finalisation documentation` | Version 1.0.0 |

---

## 5. Suivi d'avancement

### 5.1 Tableau de bord

| Phase | Progression | Statut |
|-------|-------------|--------|
| Phase 1 : Initialisation | 100% | ✅ Terminé |
| Phase 2 : Configuration | 100% | ✅ Terminé |
| Phase 3 : Modèle de données | 100% | ✅ Terminé |
| Phase 4 : API Catégories | 100% | ✅ Terminé |
| Phase 5 : API Livres | 100% | ✅ Terminé |
| Phase 6 : Finalisation | 100% | ✅ Terminé |

### 5.2 Avancement global

```
[██████████] 100%
```

### 5.3 Métriques finales

| Métrique | Valeur |
|----------|--------|
| Nombre de commits | 7 |
| Fichiers créés | ~35 |
| Endpoints implémentés | 10/10 |
| Entités Doctrine | 2 |
| Lignes de code (estimé) | ~1500 |
| Fichiers documentation | 6 |

---

## 6. Rétrospective

### 6.1 Ce qui a bien fonctionné

- **Symfony CLI** : Installation et configuration rapides du projet
- **Doctrine ORM** : Mapping des entités intuitif avec les attributs PHP 8
- **Convention de commits** : Historique clair et traçable
- **Documentation progressive** : Maintenue à jour à chaque étape

### 6.2 Points d'attention

- **Connexion PostgreSQL** : Nécessite une configuration manuelle de la base de données
- **Validation** : Les contraintes Doctrine/Validator offrent une bonne protection des données
- **Sérialisation** : La sérialisation manuelle offre un contrôle fin sur les réponses JSON

### 6.3 Compétences mobilisées

| Compétence | Application |
|------------|-------------|
| PHP 8.4 | Attributs, types stricts, constructeur promu |
| Symfony 7.2 | Routing par attributs, injection de dépendances |
| Doctrine ORM | Entités, repositories, migrations |
| API REST | CRUD, pagination, filtres, codes HTTP |
| Git | Commits atomiques, messages descriptifs |

---

## Annexes

### A. Ressources utilisées

- [Documentation Symfony 7.2](https://symfony.com/doc/7.2/index.html)
- [Documentation Doctrine ORM](https://www.doctrine-project.org/projects/orm.html)
- [Documentation PostgreSQL 17](https://www.postgresql.org/docs/17/)
- [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/)
- [Semantic Versioning](https://semver.org/lang/fr/)

### B. Outils utilisés

| Outil | Version | Utilisation |
|-------|---------|-------------|
| PHP | 8.4.13 | Runtime |
| Composer | 2.8.12 | Gestion des dépendances |
| Symfony CLI | 5.16.1 | Création et gestion du projet |
| Git | 2.x | Versionnement |
| PostgreSQL | 17 | Base de données |
| Postman / curl | - | Test des endpoints API |

### C. Structure finale du projet

```
bibliotheque-api/
├── config/
│   └── packages/
│       ├── doctrine.yaml
│       ├── doctrine_migrations.yaml
│       └── validator.yaml
├── docs/
│   ├── API_DOCUMENTATION.md
│   ├── ENVIRONMENT_SETUP.md
│   └── PROJECT_MANAGEMENT.md
├── migrations/
│   └── Version20260121172642.php
├── src/
│   ├── Controller/
│   │   └── Api/
│   │       ├── BookController.php
│   │       └── CategoryController.php
│   ├── Entity/
│   │   ├── Book.php
│   │   └── Category.php
│   └── Repository/
│       ├── BookRepository.php
│       └── CategoryRepository.php
├── CHANGELOG.md
├── CLAUDE.md
├── INSTALLATION.md
└── README.md
```
