# LSMiniSocial

## Requirements

The full Docker environment is included in `local-environment/`.

From the project root:

```bash
docker compose up -d
docker compose exec app composer install
docker compose exec app php spark migrate
```

If `docker compose up -d` appears to stay on the creation screen, check another terminal with:

```bash
docker compose ps
```

If the containers are `Up`, the environment is running.

The application is available at:

```text
http://localhost:8080
```

phpMyAdmin is available at:

```text
http://localhost:8081
```

## Environment

The project includes both environment files:

- `.env` at the project root for CodeIgniter and Docker Compose values
- `local-environment/.env` for the included Docker environment

If you need to recreate the root `.env`, copy `.env.example`:

```bash
cp .env.example .env
```

The project can run with:

```ini
CI_ENVIRONMENT = production
```

The Docker and CodeIgniter database values must match:

```ini
database.default.hostname = mysql
database.default.database = project_db
database.default.username = pw2user
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Set `DB_PASSWORD`, `DB_ROOT_PASSWORD` and `database.default.password` locally before starting Docker. Use matching database credentials and never commit them. Rotate any credentials previously published here.

For local Laragon or direct MySQL, use your own host, database, username, and password.

## Database

Run migrations after configuring `.env`:

```bash
docker compose exec app php spark migrate
```

The app includes migrations for:

- `users`
- `posts`
- `likes`
- `comments`

## Text Improvement

The frontend sends text improvement requests to:

```text
POST /ai/improve
```

The backend uses Guzzle. Configure the external endpoint with:

```ini
AI_API_URL = "https://your-provider.example/improve"
AI_API_KEY = "your-api-key"
```

The endpoint should accept JSON with `text` and return JSON containing one of these fields:

- `improved`
- `text`
- `content`

If `AI_API_URL` is not configured or the provider fails, the app returns a simple local cleanup fallback.

## Routes

Web routes:

- `GET /`
- `GET|POST /sign-up`
- `GET|POST /sign-in`
- `GET /home`
- `GET|POST /post/create`
- `GET|POST /post/edit/{id}`
- `GET|POST /profile`

API routes:

- `GET /posts`
- `POST /posts`
- `GET /posts/{id}`
- `PUT /posts/{id}`
- `DELETE /posts/{id}`
- `POST /posts/{id}/like`
- `DELETE /posts/{id}/like`
- `GET /posts/{id}/comments`
- `POST /posts/{id}/comments`
- `DELETE /comments/{id}`
- `POST /ai/improve`

## Verification

Useful checks:

```bash
docker compose up -d
docker compose exec app composer install
docker compose exec app php spark migrate
docker compose ps
```
