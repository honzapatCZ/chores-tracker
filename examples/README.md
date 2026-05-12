# Chores Tracker API

RESTful API pro Chores Tracker aplikaci.

## Base URL

```
http://localhost:8082/api
```

## Autentizace

API používá session-based autentizaci. Musíte být přihlášeni přes webové rozhraní, než budete moci volat chráněné endpointy.

## Endpointy

### GET /api/chores

Získá seznam všech úkolů.

**Query Parameters:**
- `search` (string) - Vyhledávací řetězec pro název a popis
- `category` (int) - ID kategorie pro filtrování
- `limit` (int) - Limit výsledků (max 100)
- `offset` (int) - Offset pro stránkování

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Nakoupit potraviny",
      "description": "Nákup podle předem připraveného seznamu",
      "points": 20,
      "category_id": 4,
      "created_by": 2,
      "is_active": 1,
      "created_at": "2026-05-11 15:05:12",
      "updated_at": "2026-05-11 15:05:12",
      "frequency": "weekly",
      "estimated_time": 60
    }
  ],
  "meta": {
    "total": 5,
    "limit": 20,
    "offset": 0
  }
}
```

### GET /api/chores/{id}

Získá detail konkrétního úkolu.

**Path Parameters:**
- `id` (int) - ID úkolu

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Nakoupit potraviny",
    "description": "Nákup podle předem připraveného seznamu",
    "points": 20,
    "category_id": 4,
    "created_by": 2,
    "is_active": 1,
    "created_at": "2026-05-11 15:05:12",
    "updated_at": "2026-05-11 15:05:12",
    "frequency": "weekly",
    "estimated_time": 60
  }
}
```

**Error Response (404):**
```json
{
  "success": false,
  "error": "Chore not found"
}
```

### POST /api/chores/{id}/take

Přijme úkol pro aktuálního uživatele.

**Path Parameters:**
- `id` (int) - ID úkolu

**Response:**
```json
{
  "success": true,
  "message": "Chore taken successfully",
  "data": {
    "assignment_id": 123,
    "chore_id": 1,
    "user_id": 1
  }
}
```

**Error Response (400):**
```json
{
  "success": false,
  "error": "Chore already assigned to you"
}
```

### POST /api/chores/{id}/complete

Dokončí úkol a přidělí body uživateli.

**Path Parameters:**
- `id` (int) - ID úkolu

**Response:**
```json
{
  "success": true,
  "message": "Chore completed successfully",
  "data": {
    "points_earned": 20,
    "total_points": 120
  }
}
```

**Error Response (400):**
```json
{
  "success": false,
  "error": "Cannot complete chore in current state"
}
```

### POST /api/chores/{id}/reject

Odmítne úkol.

**Path Parameters:**
- `id` (int) - ID úkolu

**Response:**
```json
{
  "success": true,
  "message": "Chore rejected successfully"
}
```

**Error Response (404):**
```json
{
  "success": false,
  "error": "Chore not assigned to you"
}
```

### GET /api/leaderboard

Získá žebříček nejaktivnějších uživatelů.

**Response:**
```json
{
  "success": true,
  "data": {
    "leaderboard": [
      {
        "id": 1,
        "username": "user1",
        "points": 150,
        "profile_image": null
      },
      {
        "id": 2,
        "username": "user2",
        "points": 120,
        "profile_image": null
      }
    ]
  }
}
```

## Příklad použití

### PHP CLI Client

Viz soubor `api_client.php` pro kompletní příklad PHP CLI klienta.

```bash
php examples/api_client.php
```

### cURL Examples

#### Získání seznamu úkolů
```bash
curl http://localhost:8082/api/chores
```

#### Získání detailu úkolu
```bash
curl http://localhost:8082/api/chores/1
```

#### Přijetí úkolu (vyžaduje přihlášení)
```bash
curl -X POST http://localhost:8082/api/chores/1/take \
  -H "Cookie: PHPSESSID=your_session_id"
```

#### Dokončení úkolu (vyžaduje přihlášení)
```bash
curl -X POST http://localhost:8082/api/chores/1/complete \
  -H "Cookie: PHPSESSID=your_session_id"
```

#### Odmítnutí úkolu (vyžaduje přihlášení)
```bash
curl -X POST http://localhost:8082/api/chores/1/reject \
  -H "Cookie: PHPSESSID=your_session_id"
```

#### Žebříček
```bash
curl http://localhost:8082/api/leaderboard
```

## HTTP Status Codes

- `200 OK` - Úspěšný požadavek
- `400 Bad Request` - Chybný požadavek
- `404 Not Found` - Zdroj nenalezen
- `500 Internal Server Error` - Chyba na serveru

## Chybové odpovědi

Všechny chybové odpovědi mají následující formát:

```json
{
  "success": false,
  "error": "Error message"
}
```

## Builder Pattern

API používá Builder Pattern pro sestavování filtrů:

```php
$filters = \App\Builders\ChoreFilterBuilder::create()
    ->withSearch('potraviny')
    ->withCategory(4)
    ->withLimit(10)
    ->withOffset(0)
    ->build();

$chores = $choreRepository->getAll($filters);
```

## Návrhové vzory

API implementuje následující návrhové vzory:
- **Repository Pattern** - Oddělení datové vrstvy
- **Dependency Injection** - Automatická injekce závislostí
- **Builder Pattern** - Fluent interface pro filtry
