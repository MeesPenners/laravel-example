# Handover note

> **Example.** Fill in the placeholders at the actual handover (chapter 11 of the development standard).

## Project overview

| Item | Description |
| --- | --- |
| Project | LabStarter |
| Goal | Test repository showing how the IKDB development standard (Production level) is applied to a Laravel application |
| Target group | Developers at IKDB Innovatielab |
| Main functionality | Authentication (login, registration, 2FA, passkeys), notes per user (create, read, update, delete) |
| Status | `v0.1.0`, not in production use |
| Technologies | See [README](../README.md) |

## Contacts

| Role | Name | Contact | For questions about |
| --- | --- | --- | --- |
| Client | `<name>` | `<email>` | Goal and scope |
| Functional owner | `<name>` | `<email>` | Functionality and priorities |
| Technical administrator | `<name>` | `<email>` | Hosting, access, deployments |
| Previous developer | `<name>` | `<email>` | Technical background |

## Delivered version

| Item | Value |
| --- | --- |
| Repository | `<repository-url>` |
| Version / tag | `v0.1.0` |
| Commit | `<commit hash>` |
| Release notes | [CHANGELOG](../CHANGELOG.md) |

## Documentation

| Topic | Location |
| --- | --- |
| Installation, starting, testing | [README](../README.md) |
| Way of working | [CONTRIBUTING](../CONTRIBUTING.md) |
| Architecture | [docs/architecture.md](architecture.md) |
| Database | [docs/database.md](database.md) |
| Technical decisions | [docs/adr](adr/) |
| Testing | [docs/testing.md](testing.md) |
| Logging | [docs/logging.md](logging.md) |
| Hosting and deployment | [docs/deployment.md](deployment.md) |
| Privacy | [docs/privacy.md](privacy.md) |

## Access and accounts

| Access | Managed by | Status for new developer |
| --- | --- | --- |
| GitHub repository | Repository administrator | ☐ Granted |
| GitHub Actions secrets | Repository administrator | ☐ Not needed / ☐ Granted |
| Hosting environment | IKDB | ☐ Granted |
| Production database | IKDB | ☐ Granted |

No passwords, keys or tokens are included in this document. Secrets are shared via OneTimeSecret (chapter 6). Access of the previous developer is revoked on: `<date>`.

## Known issues and follow-up work

| Item | Type | Impact | Priority | Workaround | Follow-up by |
| --- | --- | --- | --- | --- | --- |
| No user interface for editing notes | Postponed functionality | Users cannot edit notes in the browser | Medium | None | `<name>` |
| Automatic testing-database script fails on macOS | Technical limitation | Manual step during installation | Low | Manual step in README | `<name>` |
| Minimum coverage threshold not decided | Open decision | No coverage gate in CI | Low | n/a | Team |
| Hosting, backups and privacy arrangements not confirmed | Open decision | Not ready for production | High | n/a | IKDB |

## Important assumptions

- Each note belongs to exactly one user; there is no sharing between users.
- All authorisation is enforced on the server through policies.

## Handover checklist

| Check | Condition | Done |
| --- | --- | --- |
| Project information | Goal, functionality, status, technologies and contacts are described | ☐ |
| Installation | Another developer started the application using only the documentation | ☐ |
| Technical explanation | Architecture, data model and integrations are explained | ☐ |
| Tests | The recipient can run the tests and assess the results | ☐ |
| Version | Delivered code and documentation are tagged | ☐ |
| Access | Required accounts and rights are available and transferred securely | ☐ |
| Management | Owner and technical administrator are appointed and know their responsibilities | ☐ |
| Open items | Issues, limitations and follow-up actions are recorded and discussed | ☐ |

## Handover agreement

| Item | Value |
| --- | --- |
| Taken over by | `<name>` |
| Date | `<date>` |
| Open actions | `<list>` |
