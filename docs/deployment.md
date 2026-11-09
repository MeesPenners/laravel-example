# Hosting and deployment

> **Example.** The hosting environment and arrangements must be agreed with IKDB (chapter 9 of the development standard). Everything marked "to be agreed" still needs confirmation.

## Hosting environment and responsibilities

| Item | Arrangement |
| --- | --- |
| Hosting environment | Designated by IKDB (e.g. Tilaa), to be agreed |
| Server management | IKDB / hosting party |
| Preparing releases | Developer |
| Performing deployments | `<name>` |
| Approving releases | Technical lead |

## Server requirements

- PHP 8.3 or higher with the extensions Laravel requires
- Composer 2
- Node.js (only for building assets, can also be done in CI)
- MySQL 8.4 with a separate database and database account with only the rights the application needs
- HTTPS (required for passkeys)
- A web server pointing to the `public/` folder

## Configuration

Production settings are set as environment variables or in a server-side `.env` that is never committed. Secrets are shared via OneTimeSecret (chapter 6).

Required production values:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<domain>
LOG_STACK=daily
LOG_LEVEL=warning
DB_HOST=<host>
DB_DATABASE=<database>
DB_USERNAME=<application account, not an admin account>
DB_PASSWORD=<secret>
```

## Before deployment

- [ ] The version to deploy is a tagged release on `main` (e.g. `v0.1.0`)
- [ ] All CI checks passed for that version
- [ ] No known critical bugs open
- [ ] Release notes in `CHANGELOG.md` are up to date
- [ ] Migrations reviewed for data loss; a backup has been made
- [ ] Required configuration is available on the server

## Deployment procedure

```bash
# 1. Maintenance mode
php artisan down

# 2. Get the release
git fetch --tags
git checkout v0.1.0

# 3. Install dependencies
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# 4. Database
php artisan migrate --force

# 5. Caches
php artisan optimize

# 6. Back online
php artisan up
```

Record every production deployment:

| Version | Date and time | Performed by | Result |
| --- | --- | --- | --- |
| | | | |

## Checks after deployment

- [ ] The application is reachable over HTTPS
- [ ] Logging in works
- [ ] Creating and deleting a note works
- [ ] No new errors in `storage/logs/`
- [ ] Logs are being written

Only when these checks pass is the deployment considered successful.

## Problems and rollback

1. Investigate the error using the logs (`docs/logging.md`).
2. If a serious error cannot be fixed quickly, return to the previous working version:
   ```bash
   php artisan down
   git checkout <previous tag>
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan optimize
   php artisan up
   ```
3. Rolling back code does not roll back the database. If a migration changed data, restore the backup made before deployment, following the agreed recovery procedure.
4. Inform IKDB and record what happened.

## Backups and recovery

| Item | Arrangement |
| --- | --- |
| Backup frequency | To be agreed with IKDB |
| Retention | To be agreed with IKDB |
| Responsible for recovery | To be agreed with IKDB |
| Acceptable data loss / downtime | To be agreed with IKDB |
| Recovery test | Periodically, results recorded below |

| Date | Backup tested | Result | Performed by |
| --- | --- | --- | --- |
| | | | |
