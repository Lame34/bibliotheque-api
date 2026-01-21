# Instructions pour Claude Code

## Contexte du projet

Ce projet est réalisé dans le cadre d'une formation CDA (Concepteur Développeur d'Applications). Il servira de preuve pour valider deux compétences professionnelles :

- **CP1** : Installer et configurer son environnement de travail en fonction du projet
- **CP4** : Contribuer à la gestion d'un projet informatique

Chaque action réalisée doit être documentée de manière détaillée pour être retranscrite dans un dossier professionnel destiné à un jury d'examen.

---

## Projet à réaliser

API REST de gestion de bibliothèque personnelle permettant de gérer ses livres, les organiser par catégories, suivre son avancement de lecture et noter ses lectures.

---

## Stack technique obligatoire

- PHP 8.4
- Symfony 7.2
- PostgreSQL 17
- Doctrine ORM
- Pas d'API Platform (contrôleurs REST manuels)

---

## Fonctionnalités à implémenter

### Entité Book (Livre)
- id : identifiant auto-généré
- title : titre du livre (obligatoire)
- author : auteur (obligatoire)
- isbn : numéro ISBN (unique, facultatif)
- publicationDate : date de publication (facultatif)
- description : résumé du livre (facultatif)
- status : statut de lecture (à lire, en cours, terminé)
- rating : note de 1 à 5 (facultatif)
- review : avis personnel (facultatif)
- createdAt : date de création
- updatedAt : date de modification

### Entité Category (Catégorie)
- id : identifiant auto-généré
- name : nom de la catégorie (obligatoire, unique)
- description : description (facultatif)

### Relations
- Un livre peut avoir plusieurs catégories (ManyToMany)
- Une catégorie peut contenir plusieurs livres

### Endpoints API à créer

#### Livres
- GET /api/books : liste paginée des livres (paramètres : page, limit, status, category)
- GET /api/books/{id} : détail d'un livre
- POST /api/books : créer un livre
- PUT /api/books/{id} : modifier un livre
- DELETE /api/books/{id} : supprimer un livre

#### Catégories
- GET /api/categories : liste des catégories
- GET /api/categories/{id} : détail avec ses livres
- POST /api/categories : créer une catégorie
- PUT /api/categories/{id} : modifier une catégorie
- DELETE /api/categories/{id} : supprimer une catégorie

---

## Structure de documentation obligatoire

Tu dois créer et maintenir à jour les fichiers suivants :

### À la racine du projet

**README.md** : présentation du projet contenant :
- Description du projet
- Fonctionnalités principales
- Stack technique utilisée
- Liens vers la documentation détaillée

**CHANGELOG.md** : historique des versions au format :
```
## [1.0.0] - YYYY-MM-DD
### Ajouté
- Fonctionnalité X
- Fonctionnalité Y

### Modifié
- Modification Z
```

**INSTALLATION.md** : procédure d'installation pas à pas

### Dans le dossier /docs

**ENVIRONMENT_SETUP.md** : documentation complète pour CP1 contenant :
- Prérequis système (versions PHP, PostgreSQL, Composer, Symfony CLI)
- Chaque commande exécutée avec explication de son utilité
- Configuration de la base de données (création, utilisateur, droits)
- Configuration des variables d'environnement
- Installation des dépendances avec explication de chacune
- Structure des dossiers créée et rôle de chaque dossier
- Problèmes rencontrés et solutions appliquées

**PROJECT_MANAGEMENT.md** : documentation complète pour CP4 contenant :
- Organisation du projet (découpage en phases/tâches)
- Méthodologie de travail adoptée
- Utilisation de Git (stratégie de branches, convention de commits)
- Suivi d'avancement
- Planning prévisionnel vs réel

**API_DOCUMENTATION.md** : documentation de l'API contenant :
- Liste de tous les endpoints
- Pour chaque endpoint : méthode HTTP, URL, paramètres, corps de requête, réponse attendue, codes d'erreur
- Exemples de requêtes et réponses

---

## Règles de développement

### Git
- Faire des commits réguliers avec des messages clairs en français
- Format des commits : "type: description" (ex: "feat: ajout endpoint création livre")
- Types : feat (fonctionnalité), fix (correction), docs (documentation), refactor (refactorisation)
- Ne pas mentionner claude ni claude.md dans les commit

### Code
- Respecter les conventions Symfony
- Commenter le code quand nécessaire
- Valider les données entrantes
- Gérer les erreurs proprement avec des codes HTTP appropriés
- Retourner des réponses JSON structurées

### Documentation
- Mettre à jour la documentation à chaque étape importante
- Être précis et détaillé (la documentation servira pour un examen)
- Inclure les commandes exactes exécutées
- Expliquer les choix techniques

---

## Ordre de réalisation

1. Initialisation du projet Symfony et configuration (documenter dans ENVIRONMENT_SETUP.md)
2. Configuration de la base de données PostgreSQL (documenter dans ENVIRONMENT_SETUP.md)
3. Création des entités Book et Category avec Doctrine (documenter)
4. Création des migrations et exécution (documenter)
5. Création des repositories avec méthodes personnalisées
6. Création des contrôleurs API pour les catégories (CRUD complet)
7. Création des contrôleurs API pour les livres (CRUD complet avec filtres et pagination)
8. Tests manuels de tous les endpoints
9. Finalisation de la documentation API
10. Rédaction finale du README, CHANGELOG, PROJECT_MANAGEMENT

---

## Format des réponses API

### Succès (liste)
```json
{
    "data": [...],
    "pagination": {
        "currentPage": 1,
        "totalPages": 5,
        "totalItems": 47,
        "itemsPerPage": 10
    }
}
```

### Succès (élément unique)
```json
{
    "data": {...}
}
```

### Erreur
```json
{
    "error": {
        "code": 404,
        "message": "Livre non trouvé"
    }
}
```

---

## Rappel important

Ce projet sert de preuve pour un dossier professionnel. La documentation est aussi importante que le code. Chaque étape doit être tracée comme si tu expliquais à quelqu'un comment reproduire exactement ce que tu as fait.
```

---

# FICHIER 2 : PROMPT INITIAL

Voici ce que tu dis à Claude Code pour démarrer :

---
```
Lis le fichier CLAUDE.md à la racine du projet, il contient toutes les instructions détaillées pour ce projet.

En résumé : je suis en formation CDA et je dois créer une API REST de gestion de bibliothèque personnelle avec Symfony 7.2 et PostgreSQL 17. Ce projet doit démontrer deux compétences :
- CP1 : Installation et configuration de l'environnement
- CP4 : Gestion de projet informatique

Chaque étape doit être documentée précisément car la documentation servira pour mon dossier professionnel d'examen.

Commence par :
1. Créer le projet Symfony
2. Documenter chaque commande et configuration dans /docs/ENVIRONMENT_SETUP.md
3. Me montrer l'avancement au fur et à mesure

C'est parti, initialise le projet.