# api.note.initedit

`api.note.initedit` is the backend API for [note.initedit](../note.initedit). It provides JSON endpoints for creating, authenticating, reading, editing, and deleting notes and note tabs.

## Stack

- Laravel Lumen 8
- PHP 7.4 or PHP 8.0
- MySQL/MariaDB
- Apache with PHP in the production container

The API stores note metadata in `notes` and note content/tabs in `notes_tab`. Notes support `Public`, `Protected`, and `Private` visibility. Protected API requests use the `token` header.

## Project layout

```text
app/Http/Controllers/       API controllers
app/Http/Middleware/        CORS and note authentication
app/Note/Repositories/      Note data access
config/database.php         Database connection settings
database/migrations/        Database schema migrations
routes/web.php              API routes, grouped under /api
public/                     Web entry point
```

## Requirements

- PHP 7.4 or 8.0
- Composer 2
- MySQL or MariaDB
- PHP PDO MySQL extension

The locked development dependencies are not compatible with PHP 8.1 and newer. The GitHub Actions workflows therefore use PHP 8.0.

## Local development

```bash
cd api.note.initedit
cp .env.example .env
composer install
php artisan migrate
php -S localhost:8000 -t public
```

Configure the database and `APP_SECRET_MASALA` in `.env` before running migrations. The API is then available at `http://localhost:8000`.

Password tokens are scrypt-derived browser key material. The API stores an HMAC verifier and per-note salt (`password_salt`); it does not store the plaintext password or the encryption key.

## API endpoints

Health/version endpoints:

```text
GET /info
GET /version
```

Note endpoints are prefixed with `/api`:

```text
GET    /api/note/routes
GET    /api/note/{slug}
GET    /api/note/{slug}/tabs
GET    /api/note/{slug}/tab/{tabid}
POST   /api/note
POST   /api/note/{slug}/auth
POST   /api/note/{slug}/tab
POST   /api/note/{slug}/tabs
PATCH  /api/note/{slug}
PATCH  /api/note/{slug}/tab
PATCH  /api/note/{slug}/tab/{tabid}
DELETE /api/note/{slug}
DELETE /api/note/{slug}/tab/{tabid}
```

Read and write access for note-specific endpoints is enforced by `AuthenticateNote` middleware. The frontend sends the note token in the `token` header.

## Database and migrations

Run migrations with:

```bash
php artisan migrate --force
```

The schema uses `utf8mb4` so note content can contain emoji and other 4-byte Unicode characters. Indexed slugs use a maximum length of 191 characters for compatibility with the 767-byte index limit on older MariaDB/MySQL installations.

For an existing installation, back up the database before running migrations. Do not use `migrate:fresh` against a production database.

## Docker

Build the API image:

```bash
docker build -t initedit/api.note.initedit:local .
```

Run migrations against a running database container:

```bash
docker run --rm \
  -e API_NOTE_DATABASE=db \
  -e DB_PORT=3306 \
  -e DB_DATABASE=initedit \
  -e DB_USERNAME=root \
  -e DB_PASSWORD=secret \
  initedit/api.note.initedit:local migrate
```

Run the API:

```bash
docker run -d --name note-api -p 8000:80 \
  -e API_NOTE_DATABASE=db \
  -e DB_PORT=3306 \
  -e DB_DATABASE=initedit \
  -e DB_USERNAME=root \
  -e DB_PASSWORD=secret \
  initedit/api.note.initedit:local
```

The container reads database overrides in `start.sh`. The API listens on container port 80.

## CI/CD

GitHub Actions workflows are in `.github/workflows/`:

- `develop.yml` deploys the `develop` branch.
- `prod.yml` deploys the `main` branch.

The workflows install dependencies with PHP 8.0, create the environment file from GitHub Secrets, and deploy through SCP. Deployment paths are supplied by `DEV_DEPLOY_PATH` and `PROD_DEPLOY_PATH` secrets.
