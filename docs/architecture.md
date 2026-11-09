# Architecture

## Chosen structure

The application uses a layered structure that follows Laravel's own conventions. No extra layers or separate projects are added, because the size of the application does not require them (see section 2.1 of the development standard).

## Components and responsibilities

| Layer | Responsibility | Location |
| --- | --- | --- |
| Frontend | Screens, components, presentation, user interaction | `resources/views` (Blade, Livewire, Flux UI), `resources/css`, `resources/js` |
| Application logic | Handling user actions, validation, coordination | `app/Http/Controllers`, `app/Http/Requests`, Livewire components |
| Domain logic | Business rules and models | `app/Models`, `app/Policies` |
| Infrastructure | Database, mail, external services | Eloquent / MySQL, `config/`, `database/migrations` |

## Allowed dependencies

- Frontend calls application logic only through routes and Livewire actions.
- Controllers and form requests use models and policies; they contain no SQL.
- Models do not depend on controllers or views.
- Database access goes through Eloquent (parameter binding); user input is never concatenated into SQL.

## Validation and authorisation

All business rules, access rights and input validation are enforced on the server:

- **Authentication:** Laravel Fortify via the starter kit. Routes that require login use the `auth` middleware.
- **Authorisation:** policies, for example `NotePolicy` (only the owner may update a note), applied in the form request's `authorize()` method.
- **Validation:** form requests, for example `UpdateNoteRequest`.

Frontend validation is only a convenience for the user and never replaces these checks.

## Request flow (example: updating a note)

```mermaid
sequenceDiagram
    participant U as User
    participant R as Route (auth middleware)
    participant F as UpdateNoteRequest
    participant P as NotePolicy
    participant C as NoteController
    participant DB as MySQL

    U->>R: PUT /notes/{note}
    R->>F: authenticated request
    F->>P: can update?
    P-->>F: owner yes / no (403)
    F->>F: validate title, body
    F->>C: validated data
    C->>DB: update note
    C-->>U: redirect
```

## Technologies

| Part | Technology |
| --- | --- |
| Backend | PHP, Laravel 13 |
| Frontend | Livewire 4, Flux UI, Tailwind CSS, Vite |
| Authentication | Laravel Fortify |
| Database | MySQL 8.4 (InnoDB) |
| Tests | Pest |
| Local environment | Laravel Sail (Docker Compose) |
| CI | GitHub Actions |

## External systems

None at this moment. New integrations are documented here and in an ADR.

## Decisions

Important technical decisions are recorded in [docs/adr](adr/).
