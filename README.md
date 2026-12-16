# API Formule 1

## Requirements

- PHP 8.4
- Composer
- Symfony CLI
- Docker

## Installation

```bash
composer install
docker compose up -d
```

Créer `.env.local` avec la passphrase des clés JWT :

```bash
echo "JWT_PASSPHRASE=ta_passphrase" > .env.local
symfony console lexik:jwt:generate-keypair
```

Créer la base et charger les données :

```bash
symfony console doctrine:migrations:migrate --no-interaction
symfony console doctrine:fixtures:load --no-interaction
```

Lancer le serveur :

```bash
symfony serve -d
```

L'API répond sur http://127.0.0.1:8000.

## Connexion

Les comptes `admin` et `user` sont définis dans `config/packages/security.yaml`.
Pour changer un mot de passe, générer un hash et le coller dans ce fichier :

```bash
symfony console security:hash-password
```

Obtenir un token :

```bash
curl -X POST http://127.0.0.1:8000/api/login_check -H "Content-Type: application/json" -d '{"username": "admin", "password": "MOT_DE_PASSE"}'
```

Envoyer le token sur chaque requête :

```bash
curl http://127.0.0.1:8000/api/pilotes/titulaires -H "Authorization: Bearer TOKEN"
```

## Routes

| Méthode | Route | Accès |
|---|---|---|
| POST | `/api/login_check` | public |
| GET | `/api/pilotes/titulaires` | connecté |
| PUT | `/api/ecuries/{id}/pilotes` | connecté |
| GET | `/api/infractions?ecurie=&pilote=&date=` | connecté |
| POST | `/api/infractions` | admin |
