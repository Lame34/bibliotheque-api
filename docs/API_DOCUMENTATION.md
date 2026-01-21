# Documentation API

Documentation complète de l'API REST Bibliothèque.

---

## Table des matières

1. [Informations générales](#1-informations-générales)
2. [Format des réponses](#2-format-des-réponses)
3. [Endpoints Catégories](#3-endpoints-catégories)
4. [Endpoints Livres](#4-endpoints-livres)
5. [Codes d'erreur](#5-codes-derreur)

---

## 1. Informations générales

### 1.1 Base URL

```
http://localhost:8000/api
```

### 1.2 Format

- **Content-Type** : `application/json`
- **Encodage** : UTF-8

### 1.3 Authentification

Cette API ne requiert pas d'authentification (projet de formation).

---

## 2. Format des réponses

### 2.1 Succès - Liste avec pagination

```json
{
    "data": [
        { ... },
        { ... }
    ],
    "pagination": {
        "currentPage": 1,
        "totalPages": 5,
        "totalItems": 47,
        "itemsPerPage": 10
    }
}
```

### 2.2 Succès - Élément unique

```json
{
    "data": {
        "id": 1,
        "title": "Le Petit Prince",
        ...
    }
}
```

### 2.3 Erreur

```json
{
    "error": {
        "code": 404,
        "message": "Livre non trouvé"
    }
}
```

---

## 3. Endpoints Catégories

### 3.1 Liste des catégories

Récupère la liste de toutes les catégories.

**Requête**
```http
GET /api/categories
```

**Réponse** `200 OK`
```json
{
    "data": [
        {
            "id": 1,
            "name": "Science-Fiction",
            "description": "Romans de science-fiction"
        },
        {
            "id": 2,
            "name": "Fantasy",
            "description": "Romans fantastiques"
        }
    ]
}
```

---

### 3.2 Détail d'une catégorie

Récupère une catégorie avec ses livres associés.

**Requête**
```http
GET /api/categories/{id}
```

**Paramètres**
| Paramètre | Type | Description |
|-----------|------|-------------|
| `id` | integer | Identifiant de la catégorie |

**Réponse** `200 OK`
```json
{
    "data": {
        "id": 1,
        "name": "Science-Fiction",
        "description": "Romans de science-fiction",
        "books": [
            {
                "id": 1,
                "title": "Dune",
                "author": "Frank Herbert"
            }
        ]
    }
}
```

**Erreurs**
| Code | Message |
|------|---------|
| 404 | Catégorie non trouvée |

---

### 3.3 Créer une catégorie

Crée une nouvelle catégorie.

**Requête**
```http
POST /api/categories
Content-Type: application/json

{
    "name": "Policier",
    "description": "Romans policiers et thrillers"
}
```

**Corps de la requête**
| Champ | Type | Obligatoire | Description |
|-------|------|-------------|-------------|
| `name` | string | Oui | Nom de la catégorie (unique) |
| `description` | string | Non | Description de la catégorie |

**Réponse** `201 Created`
```json
{
    "data": {
        "id": 3,
        "name": "Policier",
        "description": "Romans policiers et thrillers"
    }
}
```

**Erreurs**
| Code | Message |
|------|---------|
| 400 | Données invalides |
| 409 | Une catégorie avec ce nom existe déjà |

---

### 3.4 Modifier une catégorie

Met à jour une catégorie existante.

**Requête**
```http
PUT /api/categories/{id}
Content-Type: application/json

{
    "name": "Policier & Thriller",
    "description": "Romans policiers, thrillers et suspense"
}
```

**Réponse** `200 OK`
```json
{
    "data": {
        "id": 3,
        "name": "Policier & Thriller",
        "description": "Romans policiers, thrillers et suspense"
    }
}
```

**Erreurs**
| Code | Message |
|------|---------|
| 400 | Données invalides |
| 404 | Catégorie non trouvée |
| 409 | Une catégorie avec ce nom existe déjà |

---

### 3.5 Supprimer une catégorie

Supprime une catégorie.

**Requête**
```http
DELETE /api/categories/{id}
```

**Réponse** `204 No Content`

*(Pas de corps de réponse)*

**Erreurs**
| Code | Message |
|------|---------|
| 404 | Catégorie non trouvée |

---

## 4. Endpoints Livres

### 4.1 Liste des livres

Récupère la liste paginée des livres avec filtres optionnels.

**Requête**
```http
GET /api/books?page=1&limit=10&status=en_cours&category=1
```

**Paramètres de requête**
| Paramètre | Type | Défaut | Description |
|-----------|------|--------|-------------|
| `page` | integer | 1 | Numéro de page |
| `limit` | integer | 10 | Nombre d'éléments par page (max 100) |
| `status` | string | - | Filtrer par statut (`a_lire`, `en_cours`, `termine`) |
| `category` | integer | - | Filtrer par ID de catégorie |

**Réponse** `200 OK`
```json
{
    "data": [
        {
            "id": 1,
            "title": "Dune",
            "author": "Frank Herbert",
            "isbn": "978-2266320481",
            "publicationDate": "1965-08-01",
            "description": "Sur la planète des sables...",
            "status": "termine",
            "rating": 5,
            "review": "Chef-d'œuvre absolu de la SF",
            "categories": [
                { "id": 1, "name": "Science-Fiction" }
            ],
            "createdAt": "2026-01-21T10:30:00+00:00",
            "updatedAt": "2026-01-21T10:30:00+00:00"
        }
    ],
    "pagination": {
        "currentPage": 1,
        "totalPages": 5,
        "totalItems": 47,
        "itemsPerPage": 10
    }
}
```

---

### 4.2 Détail d'un livre

Récupère les informations complètes d'un livre.

**Requête**
```http
GET /api/books/{id}
```

**Réponse** `200 OK`
```json
{
    "data": {
        "id": 1,
        "title": "Dune",
        "author": "Frank Herbert",
        "isbn": "978-2266320481",
        "publicationDate": "1965-08-01",
        "description": "Sur la planète des sables, Arrakis, un jeune homme...",
        "status": "termine",
        "rating": 5,
        "review": "Chef-d'œuvre absolu de la science-fiction",
        "categories": [
            { "id": 1, "name": "Science-Fiction" }
        ],
        "createdAt": "2026-01-21T10:30:00+00:00",
        "updatedAt": "2026-01-21T10:30:00+00:00"
    }
}
```

**Erreurs**
| Code | Message |
|------|---------|
| 404 | Livre non trouvé |

---

### 4.3 Créer un livre

Crée un nouveau livre.

**Requête**
```http
POST /api/books
Content-Type: application/json

{
    "title": "Le Seigneur des Anneaux",
    "author": "J.R.R. Tolkien",
    "isbn": "978-2267046892",
    "publicationDate": "1954-07-29",
    "description": "Une épopée fantastique...",
    "status": "a_lire",
    "categories": [2]
}
```

**Corps de la requête**
| Champ | Type | Obligatoire | Description |
|-------|------|-------------|-------------|
| `title` | string | Oui | Titre du livre |
| `author` | string | Oui | Auteur du livre |
| `isbn` | string | Non | Numéro ISBN (unique) |
| `publicationDate` | string | Non | Date de publication (YYYY-MM-DD) |
| `description` | string | Non | Résumé du livre |
| `status` | string | Non | Statut (`a_lire`, `en_cours`, `termine`). Défaut: `a_lire` |
| `rating` | integer | Non | Note de 1 à 5 |
| `review` | string | Non | Avis personnel |
| `categories` | array | Non | Liste des IDs de catégories |

**Réponse** `201 Created`
```json
{
    "data": {
        "id": 2,
        "title": "Le Seigneur des Anneaux",
        "author": "J.R.R. Tolkien",
        ...
    }
}
```

**Erreurs**
| Code | Message |
|------|---------|
| 400 | Données invalides |
| 409 | Un livre avec cet ISBN existe déjà |

---

### 4.4 Modifier un livre

Met à jour un livre existant.

**Requête**
```http
PUT /api/books/{id}
Content-Type: application/json

{
    "status": "termine",
    "rating": 5,
    "review": "Un classique incontournable de la fantasy"
}
```

**Réponse** `200 OK`
```json
{
    "data": {
        "id": 2,
        "title": "Le Seigneur des Anneaux",
        "status": "termine",
        "rating": 5,
        "review": "Un classique incontournable de la fantasy",
        ...
    }
}
```

**Erreurs**
| Code | Message |
|------|---------|
| 400 | Données invalides |
| 404 | Livre non trouvé |
| 409 | Un livre avec cet ISBN existe déjà |

---

### 4.5 Supprimer un livre

Supprime un livre de la bibliothèque.

**Requête**
```http
DELETE /api/books/{id}
```

**Réponse** `204 No Content`

*(Pas de corps de réponse)*

**Erreurs**
| Code | Message |
|------|---------|
| 404 | Livre non trouvé |

---

## 5. Codes d'erreur

### 5.1 Codes HTTP utilisés

| Code | Signification | Utilisation |
|------|---------------|-------------|
| 200 | OK | Requête réussie |
| 201 | Created | Ressource créée avec succès |
| 204 | No Content | Suppression réussie |
| 400 | Bad Request | Données invalides |
| 404 | Not Found | Ressource non trouvée |
| 409 | Conflict | Conflit (doublon ISBN, nom catégorie) |
| 500 | Internal Server Error | Erreur serveur |

### 5.2 Messages d'erreur

| Code | Messages possibles |
|------|-------------------|
| 400 | "Le titre est obligatoire", "L'auteur est obligatoire", "La note doit être entre 1 et 5", "Statut invalide" |
| 404 | "Livre non trouvé", "Catégorie non trouvée" |
| 409 | "Un livre avec cet ISBN existe déjà", "Une catégorie avec ce nom existe déjà" |

---

## Exemples avec cURL

### Créer une catégorie
```bash
curl -X POST http://localhost:8000/api/categories \
  -H "Content-Type: application/json" \
  -d '{"name": "Science-Fiction", "description": "Romans de SF"}'
```

### Créer un livre
```bash
curl -X POST http://localhost:8000/api/books \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Dune",
    "author": "Frank Herbert",
    "isbn": "978-2266320481",
    "status": "a_lire",
    "categories": [1]
  }'
```

### Lister les livres avec filtres
```bash
curl "http://localhost:8000/api/books?status=en_cours&page=1&limit=5"
```

### Modifier le statut d'un livre
```bash
curl -X PUT http://localhost:8000/api/books/1 \
  -H "Content-Type: application/json" \
  -d '{"status": "termine", "rating": 5, "review": "Excellent!"}'
```
