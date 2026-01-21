# Changelog

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/),
et ce projet adhère au [Versionnement Sémantique](https://semver.org/lang/fr/).

## [1.0.0] - 2026-01-21

### Ajouté
- API REST complète pour la gestion de bibliothèque personnelle
- Entité Book avec tous les champs (titre, auteur, ISBN, statut, note, avis, etc.)
- Entité Category avec relation ManyToMany vers Book
- CRUD complet pour les livres (5 endpoints)
- CRUD complet pour les catégories (5 endpoints)
- Pagination des résultats avec paramètres configurables
- Filtrage des livres par statut et par catégorie
- Validation des données avec messages d'erreur en français
- Documentation complète de l'API
- Documentation CP1 (installation et configuration environnement)
- Documentation CP4 (gestion de projet)

---

## [0.5.0] - 2026-01-21

### Ajouté
- Contrôleur API BookController avec CRUD complet
- Endpoint GET /api/books : liste paginée avec filtres (status, category)
- Endpoint GET /api/books/{id} : détail d'un livre
- Endpoint POST /api/books : création d'un livre
- Endpoint PUT /api/books/{id} : modification d'un livre
- Endpoint DELETE /api/books/{id} : suppression d'un livre

---

## [0.4.0] - 2026-01-21

### Ajouté
- Contrôleur API CategoryController avec CRUD complet
- Endpoint GET /api/categories : liste des catégories
- Endpoint GET /api/categories/{id} : détail avec livres associés
- Endpoint POST /api/categories : création d'une catégorie
- Endpoint PUT /api/categories/{id} : modification d'une catégorie
- Endpoint DELETE /api/categories/{id} : suppression d'une catégorie

---

## [0.3.0] - 2026-01-21

### Ajouté
- Entité Book avec attributs Doctrine et contraintes de validation
- Entité Category avec attributs Doctrine et contraintes de validation
- Relation ManyToMany entre Book et Category
- Repository BookRepository avec méthodes de pagination et filtrage
- Repository CategoryRepository avec méthodes de recherche
- Migration initiale pour créer les tables

---

## [0.2.0] - 2026-01-21

### Ajouté
- Installation de Doctrine ORM (symfony/orm-pack)
- Installation de Symfony Serializer pour la sérialisation JSON
- Installation de Symfony Validator pour la validation des données
- Installation de Maker Bundle pour le développement
- Configuration de la connexion PostgreSQL

---

## [0.1.0] - 2026-01-21

### Ajouté
- Création du projet Symfony 7.2 avec la commande `symfony new`
- Initialisation du dépôt Git
- Configuration initiale du framework
- Structure de base des dossiers Symfony
- Fichiers de documentation :
  - README.md : présentation du projet
  - CHANGELOG.md : historique des versions
  - INSTALLATION.md : guide d'installation
  - docs/ENVIRONMENT_SETUP.md : configuration environnement (CP1)
  - docs/PROJECT_MANAGEMENT.md : gestion de projet (CP4)
  - docs/API_DOCUMENTATION.md : documentation API
