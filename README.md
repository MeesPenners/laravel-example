# LabStarter

Test repository for applying the IKDB Innovatielab development standard (Production level) to a Laravel application.

## Tech stack

- Laravel 13 with the Livewire 4 starter kit (Flux UI, Tailwind CSS)
- Laravel Fortify authentication (login, registration, password reset, email verification, two-factor authentication, passkeys)
- MySQL 8.4 (InnoDB)
- Pest for automated tests
- Laravel Sail (Docker Compose) for the local development environment
- GitHub Actions for automated checks

## Requirements

- Docker Desktop (running)
- Git
- PHP 8.3 or higher and Composer (only needed for the first `composer install`)

## Installation

```bash
git clone <repository-url> LabStarter
cd LabStarter
composer install
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```

Wait until MySQL is ready (`./vendor/bin/sail logs mysql` shows `ready for connections` with `port: 3306`).

### Testing database (one-time manual step)

The automatic Sail script that creates the `testing` database does not run on our setup. Create it manually:

```bash
./vendor/bin/sail exec mysql mysql -uroot -p<DB_PASSWORD> \
  -e "CREATE DATABASE IF NOT EXISTS testing; GRANT ALL ON testing.* TO 'sail'@'%';"
```

Use the `DB_PASSWORD` value from your `.env`.

### Database and frontend

```bash
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

The seeders only create fictional data.

## Running the application

| Action | Command |
| --- | --- |
| Start | `./vendor/bin/sail up -d` |
| Stop | `./vendor/bin/sail down` |
| Frontend dev server | `./vendor/bin/sail npm run dev` |
| Reset development data | `./vendor/bin/sail artisan migrate:fresh --seed` |

The application runs on `http://localhost` (or the port set in `APP_PORT`).

## Tests and quality checks

```bash
./vendor/bin/sail artisan test             # all tests
./vendor/bin/sail artisan test --coverage  # with code coverage
./vendor/bin/sail bin pint --test          # code style check
./vendor/bin/sail composer audit           # dependency vulnerabilities
```

Tests use the separate `testing` database and never touch development or production data. For coverage, set `SAIL_XDEBUG_MODE=develop,debug,coverage` in `.env`.

The same checks run in GitHub Actions on every pull request to `main` and `develop`.

## Configuration and secrets

`.env` is never committed. `.env.example` lists the required settings without real values. Request access to real secrets from the repository administrator; secrets are shared via OneTimeSecret (see chapter 6 of the development standard).

## Documentation

- [Contributing guidelines](CONTRIBUTING.md)
- [Architecture](docs/architecture.md)
- [Database](docs/database.md)
- [Architecture Decision Records](docs/adr/)
- [Testing](docs/testing.md)
- [Logging](docs/logging.md)
- [Hosting and deployment](docs/deployment.md)
- [Privacy](docs/privacy.md)
- [Handover note](docs/handover.md)
- [Changelog](CHANGELOG.md)

## Contacts

| Role | Name |
| --- | --- |
| Repository administrator | `<name>` |
| Technical lead | `<name>` |
| Functional owner | `<name>` |
