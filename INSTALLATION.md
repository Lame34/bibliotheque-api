# Guide d'installation

Ce document décrit la procédure d'installation pas à pas du projet Bibliothèque API.

## Prérequis

Avant de commencer, assurez-vous d'avoir installé :

| Logiciel | Version minimale | Vérification |
|----------|------------------|--------------|
| PHP | 8.4 | `php -v` |
| Composer | 2.x | `composer --version` |
| Symfony CLI | 5.x | `symfony version` |
| PostgreSQL | 17 | `psql --version` |

## Étape 1 : Cloner le projet

```bash
git clone <url-du-repository>
cd bibliotheque-api
```

## Étape 2 : Installer les dépendances PHP

```bash
composer install
```

Cette commande installe toutes les dépendances définies dans `composer.json`.

## Étape 3 : Configurer la base de données

### 3.1 Créer la base de données PostgreSQL

```sql
-- Se connecter à PostgreSQL en tant qu'administrateur
psql -U postgres

-- Créer un utilisateur pour l'application
CREATE USER bibliotheque_user WITH PASSWORD 'votre_mot_de_passe';

-- Créer la base de données
CREATE DATABASE bibliotheque_db OWNER bibliotheque_user;

-- Accorder les privilèges
GRANT ALL PRIVILEGES ON DATABASE bibliotheque_db TO bibliotheque_user;

-- Quitter
\q
```

### 3.2 Configurer les variables d'environnement

Copier le fichier `.env` en `.env.local` et modifier la ligne `DATABASE_URL` :

```bash
cp .env .env.local
```

Éditer `.env.local` :

```env
DATABASE_URL="postgresql://bibliotheque_user:votre_mot_de_passe@127.0.0.1:5432/bibliotheque_db?serverVersion=17&charset=utf8"
```

## Étape 4 : Créer le schéma de base de données

```bash
# Créer la base de données (si pas déjà fait)
php bin/console doctrine:database:create

# Exécuter les migrations
php bin/console doctrine:migrations:migrate
```

## Étape 5 : Vérifier l'installation

```bash
# Vérifier que Symfony fonctionne
symfony check:requirements

# Lancer le serveur de développement
symfony server:start
```

L'API est maintenant accessible à l'adresse : `http://127.0.0.1:8000`

## Étape 6 : Tester l'API

```bash
# Tester l'endpoint de base
curl http://127.0.0.1:8000/api/books
```

## Dépannage

### Erreur de connexion à PostgreSQL

Vérifiez que :
1. Le service PostgreSQL est démarré
2. Les identifiants dans `.env.local` sont corrects
3. L'utilisateur a les droits sur la base de données

### Erreur de dépendances PHP

```bash
# Vérifier les extensions PHP requises
php -m | grep -E "(pdo|pgsql|intl|mbstring)"

# Si une extension manque, l'activer dans php.ini
```

## Ressources

- [Documentation Symfony](https://symfony.com/doc/current/index.html)
- [Documentation Doctrine](https://www.doctrine-project.org/projects/orm.html)
- [Documentation PostgreSQL](https://www.postgresql.org/docs/)
