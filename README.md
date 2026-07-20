# API DGI / ANIP — Backend Symfony 7

API REST de consultation des référentiels **DGI** (IFU) et **ANIP** (NPI).

## Stack

- Symfony 7.4 / PHP 8.3+
- PostgreSQL 17
- Doctrine ORM + Migrations + Fixtures
- NelmioApiDocBundle (`/api/doc`)
- Monolog, Validator, Serializer
- PHPUnit

## Architecture

```
src/
  Controller/        # Routes HTTP uniquement
  Service/           # Logique métier
  Repository/        # Accès données
  Entity/            # Modèle Doctrine
  DTO/               # Réponses API (jamais d'entités exposées)
  Exception/         # Exceptions métier
  Validator/         # Contraintes IFU / NPI
  EventSubscriber/   # Erreurs JSON + logs API
  DataFixtures/      # Jeux de données
```

## Prérequis

- PHP 8.3+ avec extensions `pdo_pgsql`, `pgsql`, `ctype`, `iconv`
- Composer
- PostgreSQL
- Symfony CLI (recommandé)

## Installation

```bash
composer install
```

Configurer `.env` (ou `.env.local`) :

```env
APP_ENV=dev
APP_SECRET=changez_moi
DATABASE_URL="postgresql://app:ChangeMe123@127.0.0.1:5432/dgi_anip?serverVersion=17&charset=utf8"
```

## Base de données

```bash
php bin/console doctrine:database:create
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
```

## Serveur de développement

```bash
symfony server:start
# ou
php -S 127.0.0.1:8000 -t public
```

## Endpoints

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/api/v1/dgi/{ifu}` | Recherche entreprise par IFU (13 chiffres) |
| GET | `/api/v1/anip/{npi}` | Recherche personne par NPI (16 chiffres) |
| GET | `/api/v1/health` | Santé API + PostgreSQL |
| GET | `/api/doc` | Swagger UI |

### Exemples

```bash
curl http://127.0.0.1:8000/api/v1/dgi/1234567890123
curl http://127.0.0.1:8000/api/v1/anip/1234567890123456
curl http://127.0.0.1:8000/api/v1/health
```

## Tests

```bash
php bin/phpunit
```

## Logs API

Chaque appel `/api/*` est journalisé dans `var/log/api_dev.log` (date, IP, méthode, URI, durée, code HTTP, exception éventuelle).

## Déploiement Render

Fichiers fournis : `Dockerfile`, `docker/entrypoint.sh`, `render.yaml`.

### 1. Pousser le code sur GitHub

### 2. Créer le service sur Render

- New → Blueprint (si `render.yaml`) **ou** Web Service → Docker
- Root directory : dépôt du projet
- Health check : `/api/v1/health`

### 3. Variables d'environnement (Dashboard Render)

| Clé | Valeur |
|-----|--------|
| `APP_ENV` | `prod` |
| `APP_DEBUG` | `0` |
| `APP_SECRET` | généré automatiquement ou secret aléatoire |
| `TRUSTED_PROXIES` | `0.0.0.0/0` |
| `DATABASE_URL` | URL Neon **sans** `channel_binding` (voir ci-dessous) |
| `DEFAULT_URI` | `https://<ton-service>.onrender.com` (après premier deploy) |

**DATABASE_URL compatible PHP/PDO** (à coller dans Render — ne pas committer) :

```text
postgresql://USER:PASSWORD@HOST/neondb?sslmode=require&serverVersion=16
```

> Retirer `channel_binding=require` : non supporté correctement par PDO PostgreSQL.

Au démarrage, le conteneur exécute automatiquement les migrations.

### 4. Charger les données de référence

Le seed s'exécute **automatiquement** au démarrage du conteneur (`app:seed-referentials`, idempotent).

Sans Shell Render, tu peux aussi peupler Neon **depuis ta machine locale** :

```bash
$env:DATABASE_URL="postgresql://neondb_owner:xxx@ep-xxx.neon.tech/neondb?sslmode=require&serverVersion=16"
php bin/console app:seed-referentials
```

### 5. Vérifier

```text
https://<ton-service>.onrender.com/api/v1/health
https://<ton-service>.onrender.com/api/doc
```
