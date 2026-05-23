# LSMiniSocial

LSMiniSocial is a CodeIgniter 4 web application for the La Salle community. Students can register, sign in, create posts, upload images, like posts, write comments, manage their profile, and improve post drafts through a backend text-improvement endpoint.

## Main Features

- Landing page for guests and authenticated feed at `/home`
- Sign-up and sign-in with La Salle email validation
- Session-based authentication with CodeIgniter filters
- Post CRUD through page controllers and JSON API endpoints
- Likes and comments through API endpoints consumed with JavaScript
- Profile editing, avatar upload, password update, logout, and account deletion
- English and Spanish language files with automatic browser language detection
- Backend text-improvement endpoint through `/ai/improve` using Guzzle

## Stack

- Docker Compose
- PHP 8.4 in the provided Docker image
- CodeIgniter 4
- Composer
- MySQL
- Guzzle

## Setup

From the project root:

```bash
docker compose up -d
docker compose exec app composer install
docker compose exec app php spark migrate
```

Open the application at:

```text
http://localhost:8080
```

Open phpMyAdmin at:

```text
http://localhost:8081
```

## Project Structure

The full local Docker environment is included in `local-environment/`. The root `docker-compose.yaml` points to the Docker files inside `local-environment/`.

The project includes:

- CodeIgniter migrations in `app/Database/Migrations/`
- Root `.env` for CodeIgniter and root Docker Compose values
- `local-environment/.env` for the included Docker environment
- Database tables are created by CodeIgniter migrations

See [INSTRUCTIONS.md](INSTRUCTIONS.md) for setup, migrations, routes, and configuration notes.
