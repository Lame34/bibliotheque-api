# Bibliothèque API

API REST de gestion de bibliothèque personnelle développée dans le cadre d'une formation CDA (Concepteur Développeur d'Applications).

## Description

Cette application permet de gérer une bibliothèque personnelle avec les fonctionnalités suivantes :

- **Gestion des livres** : Ajouter, modifier, supprimer et consulter des livres
- **Gestion des catégories** : Organiser les livres par catégories
- **Suivi de lecture** : Suivre l'avancement de lecture (à lire, en cours, terminé)
- **Notes et avis** : Noter les livres de 1 à 5 étoiles et ajouter un avis personnel
- **Filtrage et pagination** : Rechercher des livres par catégorie ou statut

## Stack technique

| Technologie | Version | Description |
|-------------|---------|-------------|
| PHP | 8.4 | Langage de programmation |
| Symfony | 7.2 | Framework PHP |
| PostgreSQL | 17 | Base de données relationnelle |
| Doctrine ORM | 3.x | Mapping objet-relationnel |
| Composer | 2.x | Gestionnaire de dépendances PHP |

## Documentation

- [Installation](INSTALLATION.md) - Procédure d'installation pas à pas
- [Configuration de l'environnement](docs/ENVIRONMENT_SETUP.md) - Détails de l'installation et configuration (CP1)
- [Gestion de projet](docs/PROJECT_MANAGEMENT.md) - Organisation et méthodologie (CP4)
- [Documentation API](docs/API_DOCUMENTATION.md) - Endpoints et utilisation de l'API

## Compétences professionnelles démontrées

Ce projet sert de preuve pour le dossier professionnel CDA :

- **CP1** : Installer et configurer son environnement de travail en fonction du projet
- **CP4** : Contribuer à la gestion d'un projet informatique

## Structure du projet

```
bibliotheque-api/
├── config/              # Configuration Symfony
├── docs/                # Documentation détaillée
│   ├── ENVIRONMENT_SETUP.md
│   ├── PROJECT_MANAGEMENT.md
│   └── API_DOCUMENTATION.md
├── public/              # Point d'entrée web
├── src/
│   ├── Controller/      # Contrôleurs API
│   ├── Entity/          # Entités Doctrine
│   └── Repository/      # Repositories
├── CHANGELOG.md         # Historique des versions
├── INSTALLATION.md      # Guide d'installation
└── README.md            # Ce fichier
```

## Démarrage rapide

```bash
# Cloner le projet
git clone <url-du-repo>
cd bibliotheque-api

# Installer les dépendances
composer install

# Configurer la base de données (voir INSTALLATION.md)
# Lancer les migrations
php bin/console doctrine:migrations:migrate

# Démarrer le serveur
symfony server:start
```

## Licence

Projet réalisé dans un cadre pédagogique - Formation CDA.
