# API DGI / ANIP — Next.js

API REST de consultation des référentiels **DGI** (IFU) et **ANIP** (NPI).

## Stack

- Next.js 16 (App Router)
- TypeScript
- PostgreSQL + Prisma
- Zod (validation)
- Vitest

## Architecture

```
src/
  app/api/v1/     # Routes HTTP versionnées
  services/       # Logique métier
  validators/     # Validation IFU / NPI
  dto/            # Types de réponse
  lib/            # Prisma, erreurs, logs, OpenAPI
prisma/           # Schéma + seed
tests/            # Tests unitaires
```

## Installation

```bash
npm install
cp .env.example .env
# renseigner DATABASE_URL
npx prisma db push
npm run db:seed
npm run dev
```

## Endpoints

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/api/v1/dgi/{ifu}` | Recherche IFU (13 chiffres) |
| GET | `/api/v1/anip/{npi}` | Recherche NPI (10 chiffres) |
| GET | `/api/v1/health` | Santé API + PostgreSQL |
| GET | `/api/doc` | Swagger UI |

## Tests

```bash
npm test
```

## Déploiement Vercel

1. Pousser le dépôt sur GitHub
2. Importer le projet sur [vercel.com](https://vercel.com)
3. Variable d'environnement : `DATABASE_URL` (Neon avec `sslmode=require`) — requise **au build** et au runtime
4. Deploy — `vercel.json` exécute automatiquement :
   - `prisma generate`
   - `npm run db:prepare` (vide la table ANIP si des NPI 16 chiffres bloquent la migration)
   - `prisma db push` (schéma)
   - `npm run db:seed:anip` (données ANIP de test)
   - `next build`
5. Au cold start, `instrumentation.ts` ré-applique le seed ANIP avant le reste de l'API

Pour peupler aussi le référentiel DGI sur Neon : `npm run db:seed` en local pointant vers la même `DATABASE_URL`.
