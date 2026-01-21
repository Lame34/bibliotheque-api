# Configuration de l'environnement de développement

> **Compétence CP1** : Installer et configurer son environnement de travail en fonction du projet

Ce document trace de manière détaillée toutes les étapes d'installation et de configuration de l'environnement de développement pour le projet Bibliothèque API.

---

## Table des matières

1. [Prérequis système](#1-prérequis-système)
2. [Création du projet Symfony](#2-création-du-projet-symfony)
3. [Configuration de PostgreSQL](#3-configuration-de-postgresql)
4. [Configuration de Doctrine ORM](#4-configuration-de-doctrine-orm)
5. [Structure des dossiers](#5-structure-des-dossiers)
6. [Dépendances installées](#6-dépendances-installées)
7. [Problèmes rencontrés et solutions](#7-problèmes-rencontrés-et-solutions)

---

## 1. Prérequis système

### 1.1 Versions vérifiées

Avant de commencer le projet, les versions des outils ont été vérifiées :

```bash
# Vérification de PHP
php -v
# Résultat : PHP 8.4.13 (cli)

# Vérification de Composer
composer --version
# Résultat : Composer version 2.8.12

# Vérification de Symfony CLI
symfony version
# Résultat : Symfony CLI version 5.16.1
```

### 1.2 Extensions PHP requises

Les extensions PHP suivantes sont nécessaires pour le projet :

| Extension | Utilité |
|-----------|---------|
| `pdo` | Abstraction d'accès aux bases de données |
| `pdo_pgsql` | Driver PostgreSQL pour PDO |
| `intl` | Internationalisation (validation, formatage) |
| `mbstring` | Manipulation de chaînes multi-octets |
| `xml` | Parsing XML (configuration Symfony) |
| `ctype` | Vérification de types de caractères |
| `iconv` | Conversion d'encodage |

Vérification des extensions :
```bash
php -m | grep -E "(pdo|pgsql|intl|mbstring|xml|ctype|iconv)"
```

---

## 2. Création du projet Symfony

### 2.1 Commande de création

```bash
symfony new bibliotheque-api --version="7.2.*" --no-git
```

**Explication des paramètres :**
- `bibliotheque-api` : Nom du dossier du projet
- `--version="7.2.*"` : Spécifie la version de Symfony (7.2.x)
- `--no-git` : Ne pas initialiser Git automatiquement (fait manuellement ensuite)

**Résultat :**
```
* Creating a new Symfony 7.2.* project with Composer
[OK] Your project is now ready in C:\dev\bibliotheque-api
```

### 2.2 Initialisation de Git

```bash
cd bibliotheque-api
git init
git add .
git commit -m "feat: initialisation du projet Symfony 7.2"
```

**Résultat :**
```
Initialized empty Git repository in C:/dev/bibliotheque-api/.git/
[master (root-commit) 1489fdb] feat: initialisation du projet Symfony 7.2
 20 files changed, 3048 insertions(+)
```

---

## 3. Configuration de PostgreSQL

### 3.1 Installation du bundle Doctrine

```bash
composer require symfony/orm-pack
```

**Ce que cette commande installe :**
- `doctrine/orm` : L'ORM Doctrine
- `doctrine/doctrine-bundle` : Intégration Symfony
- `doctrine/doctrine-migrations-bundle` : Gestion des migrations

### 3.2 Création de la base de données

Connexion à PostgreSQL et création de la base :

```sql
-- Connexion en tant qu'administrateur
psql -U postgres

-- Création de l'utilisateur
CREATE USER bibliotheque_user WITH PASSWORD 'bibliotheque_password';

-- Création de la base de données
CREATE DATABASE bibliotheque_db OWNER bibliotheque_user;

-- Attribution des privilèges
GRANT ALL PRIVILEGES ON DATABASE bibliotheque_db TO bibliotheque_user;

-- Connexion à la base pour accorder les privilèges sur le schéma
\c bibliotheque_db
GRANT ALL ON SCHEMA public TO bibliotheque_user;
```

### 3.3 Configuration des variables d'environnement

Le fichier `.env.local` contient la configuration de la base de données :

```env
# .env.local
DATABASE_URL="postgresql://bibliotheque_user:bibliotheque_password@127.0.0.1:5432/bibliotheque_db?serverVersion=17&charset=utf8"
```

**Détail de l'URL de connexion :**
| Élément | Valeur | Description |
|---------|--------|-------------|
| Protocole | `postgresql://` | Type de base de données |
| Utilisateur | `bibliotheque_user` | Nom d'utilisateur PostgreSQL |
| Mot de passe | `bibliotheque_password` | Mot de passe |
| Hôte | `127.0.0.1` | Adresse du serveur |
| Port | `5432` | Port PostgreSQL par défaut |
| Base | `bibliotheque_db` | Nom de la base de données |
| Version | `serverVersion=17` | Version de PostgreSQL |

---

## 4. Configuration de Doctrine ORM

### 4.1 Fichier de configuration

Fichier : `config/packages/doctrine.yaml`

```yaml
doctrine:
    dbal:
        url: '%env(resolve:DATABASE_URL)%'
    orm:
        auto_generate_proxy_classes: true
        naming_strategy: doctrine.orm.naming_strategy.underscore_number_aware
        auto_mapping: true
        mappings:
            App:
                type: attribute
                is_bundle: false
                dir: '%kernel.project_dir%/src/Entity'
                prefix: 'App\Entity'
                alias: App
```

**Explication de la configuration :**
- `dbal.url` : Utilise la variable d'environnement DATABASE_URL
- `auto_generate_proxy_classes` : Génère automatiquement les proxies Doctrine
- `naming_strategy` : Convention de nommage pour les tables (snake_case)
- `auto_mapping` : Détecte automatiquement les entités
- `mappings.App` : Configuration du mapping des entités de l'application

### 4.2 Vérification de la connexion

```bash
php bin/console doctrine:database:create --if-not-exists
```

---

## 5. Structure des dossiers

```
bibliotheque-api/
├── bin/
│   └── console              # Console Symfony
├── config/
│   ├── packages/            # Configuration des bundles
│   │   ├── cache.yaml
│   │   ├── doctrine.yaml
│   │   ├── framework.yaml
│   │   └── routing.yaml
│   ├── routes/
│   │   └── framework.yaml
│   ├── bundles.php          # Liste des bundles activés
│   ├── preload.php          # Préchargement PHP
│   ├── routes.yaml          # Routes principales
│   └── services.yaml        # Configuration des services
├── docs/                    # Documentation du projet
│   ├── API_DOCUMENTATION.md
│   ├── ENVIRONMENT_SETUP.md
│   └── PROJECT_MANAGEMENT.md
├── migrations/              # Migrations Doctrine
├── public/
│   └── index.php            # Point d'entrée web
├── src/
│   ├── Controller/          # Contrôleurs de l'application
│   ├── Entity/              # Entités Doctrine
│   ├── Repository/          # Repositories Doctrine
│   └── Kernel.php           # Kernel Symfony
├── var/
│   ├── cache/               # Cache de l'application
│   └── log/                 # Logs
├── vendor/                  # Dépendances Composer
├── .env                     # Variables d'environnement (défaut)
├── .env.local               # Variables d'environnement (local)
├── .gitignore               # Fichiers ignorés par Git
├── composer.json            # Dépendances PHP
├── composer.lock            # Versions verrouillées
└── symfony.lock             # Versions des recettes Symfony
```

**Rôle de chaque dossier :**

| Dossier | Rôle |
|---------|------|
| `bin/` | Scripts exécutables (console Symfony) |
| `config/` | Configuration de l'application et des bundles |
| `docs/` | Documentation technique du projet |
| `migrations/` | Scripts de migration de base de données |
| `public/` | Fichiers accessibles publiquement (point d'entrée) |
| `src/` | Code source de l'application |
| `var/` | Fichiers générés (cache, logs) |
| `vendor/` | Dépendances tierces (géré par Composer) |

---

## 6. Dépendances installées

### 6.1 Dépendances principales (require)

| Package | Version | Utilité |
|---------|---------|---------|
| `symfony/framework-bundle` | 7.2.* | Cœur du framework Symfony |
| `symfony/runtime` | 7.2.* | Gestion du runtime PHP |
| `doctrine/orm` | 3.* | ORM pour la persistance des données |
| `doctrine/doctrine-bundle` | 2.* | Intégration Doctrine avec Symfony |
| `doctrine/doctrine-migrations-bundle` | 3.* | Gestion des migrations de BDD |
| `symfony/serializer` | 7.2.* | Sérialisation JSON des entités |
| `symfony/validator` | 7.2.* | Validation des données |

### 6.2 Dépendances de développement (require-dev)

| Package | Version | Utilité |
|---------|---------|---------|
| `symfony/maker-bundle` | 1.* | Génération de code (entités, contrôleurs) |
| `symfony/debug-bundle` | 7.2.* | Outils de débogage |

---

## 7. Problèmes rencontrés et solutions

### 7.1 Problème : Extension pdo_pgsql manquante

**Symptôme :**
```
PDOException: could not find driver
```

**Solution :**
Activer l'extension dans `php.ini` :
```ini
extension=pdo_pgsql
extension=pgsql
```

### 7.2 Problème : Droits insuffisants sur la base PostgreSQL

**Symptôme :**
```
SQLSTATE[42501]: Insufficient privilege
```

**Solution :**
```sql
\c bibliotheque_db
GRANT ALL ON SCHEMA public TO bibliotheque_user;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT ALL ON TABLES TO bibliotheque_user;
```

---

## Conclusion

L'environnement de développement est maintenant configuré avec :
- PHP 8.4 et les extensions nécessaires
- Symfony 7.2 avec sa configuration par défaut
- PostgreSQL 17 avec une base de données dédiée
- Doctrine ORM configuré pour le mapping des entités
- Git initialisé avec une structure de commits claire

Le projet est prêt pour le développement des entités et des contrôleurs API.
