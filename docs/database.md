# Database

MySQL 8.4 with the InnoDB storage engine. All schema changes are made through migrations in `database/migrations`.

## Data model

```mermaid
erDiagram
    users ||--o{ notes : owns
    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        timestamps created_at_updated_at
    }
    notes {
        bigint id PK
        bigint user_id FK
        string title
        text body
        timestamps created_at_updated_at
    }
```

The starter kit also creates supporting tables (`password_reset_tokens`, `sessions`, `cache`, `jobs` and two-factor/passkey related columns or tables). See the migrations for their exact structure.

## Data dictionary

### notes

| Field | Type | Required | Description |
| --- | --- | --- | --- |
| `id` | bigint | yes | Primary key |
| `user_id` | bigint | yes | Foreign key to `users.id`; the owner of the note |
| `title` | string(255) | yes | Title of the note |
| `body` | text | yes | Content of the note |
| `created_at`, `updated_at` | timestamp | no | Set by Laravel |

## Environments

| Environment | Database | Data |
| --- | --- | --- |
| Development | `labstarter` (see `DB_DATABASE`) | Fictional seed data |
| Automated tests | `testing` | Rebuilt for every test (`RefreshDatabase`) |
| Production | to be agreed with IKDB | Real data, separate credentials |

Each environment uses its own database account. The application never uses a database administrator account.

## Seeders

Seeders in `database/seeders` only create fictional data and are never run against production.

## Migrations

- Test every migration on a fresh database (`migrate:fresh`) and on an existing database (`migrate`) before release.
- Rolling back a migration is not always safe; describe the recovery strategy in the pull request when a migration changes or removes existing data.

## Backups and recovery

To be agreed with IKDB and the hosting party before production use (see section 3.7 of the development standard).
