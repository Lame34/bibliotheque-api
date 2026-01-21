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
| Création du projet Symfony | ✅ Terminé | `symfony new bibliotheque-api` |
| Initialisation Git | ✅ Terminé | Premier commit |
| Structure documentation | ✅ Terminé | README, CHANGELOG, /docs |

### Phase 2 : Configuration (0.2.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| Installation Doctrine | ⬜ À faire | `composer require orm-pack` |
| Configuration PostgreSQL | ⬜ À faire | DATABASE_URL |
| Vérification connexion | ⬜ À faire | Test de connexion BDD |

### Phase 3 : Modèle de données (0.3.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| Entité Book | ⬜ À faire | Création avec tous les champs |
| Entité Category | ⬜ À faire | Création avec tous les champs |
| Relation ManyToMany | ⬜ À faire | Liaison Book ↔ Category |
| Migrations | ⬜ À faire | Création et exécution |

### Phase 4 : API Catégories (0.4.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| GET /api/categories | ⬜ À faire | Liste des catégories |
| GET /api/categories/{id} | ⬜ À faire | Détail avec livres |
| POST /api/categories | ⬜ À faire | Création |
| PUT /api/categories/{id} | ⬜ À faire | Modification |
| DELETE /api/categories/{id} | ⬜ À faire | Suppression |

### Phase 5 : API Livres (0.5.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| GET /api/books | ⬜ À faire | Liste paginée avec filtres |
| GET /api/books/{id} | ⬜ À faire | Détail d'un livre |
| POST /api/books | ⬜ À faire | Création |
| PUT /api/books/{id} | ⬜ À faire | Modification |
| DELETE /api/books/{id} | ⬜ À faire | Suppression |

### Phase 6 : Finalisation (1.0.0)

| Tâche | Statut | Description |
|-------|--------|-------------|
| Tests manuels | ⬜ À faire | Test de tous les endpoints |
| Documentation API | ⬜ À faire | Compléter API_DOCUMENTATION.md |
| Validation CP1 | ⬜ À faire | Relecture ENVIRONMENT_SETUP.md |
| Validation CP4 | ⬜ À faire | Relecture PROJECT_MANAGEMENT.md |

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

- **main** (ou master) : Branche principale contenant le code stable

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

**Exemples :**
```
feat: ajout endpoint création livre
fix: correction validation ISBN
docs: mise à jour documentation API
refactor: extraction méthode pagination
```

### 4.3 Historique des commits

| Date | Commit | Description |
|------|--------|-------------|
| 2026-01-21 | `feat: initialisation du projet Symfony 7.2` | Création projet |
| 2026-01-21 | `docs: ajout structure documentation` | README, CHANGELOG, /docs |
| ... | ... | ... |

---

## 5. Suivi d'avancement

### 5.1 Tableau de bord

| Phase | Progression | Statut |
|-------|-------------|--------|
| Phase 1 : Initialisation | 100% | ✅ Terminé |
| Phase 2 : Configuration | 0% | 🔄 En cours |
| Phase 3 : Modèle de données | 0% | ⬜ À faire |
| Phase 4 : API Catégories | 0% | ⬜ À faire |
| Phase 5 : API Livres | 0% | ⬜ À faire |
| Phase 6 : Finalisation | 0% | ⬜ À faire |

### 5.2 Avancement global

```
[██░░░░░░░░] 15%
```

### 5.3 Métriques

| Métrique | Valeur |
|----------|--------|
| Nombre de commits | 1 |
| Fichiers créés | ~25 |
| Endpoints implémentés | 0/10 |
| Documentation | 4 fichiers |

---

## 6. Rétrospective

### 6.1 Ce qui a bien fonctionné

- Installation rapide avec Symfony CLI
- Configuration claire de l'environnement
- Documentation maintenue à jour

### 6.2 Difficultés rencontrées

*(À compléter au fil du projet)*

### 6.3 Leçons apprises

*(À compléter au fil du projet)*

---

## Annexes

### A. Ressources utilisées

- [Documentation Symfony](https://symfony.com/doc/current/index.html)
- [Documentation Doctrine](https://www.doctrine-project.org/projects/orm.html)
- [Documentation PostgreSQL](https://www.postgresql.org/docs/)
- [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/)

### B. Outils utilisés

| Outil | Version | Utilisation |
|-------|---------|-------------|
| VS Code | Latest | Éditeur de code |
| Git | 2.x | Versionnement |
| Postman / curl | Latest | Test API |
| pgAdmin | 4.x | Administration PostgreSQL |
