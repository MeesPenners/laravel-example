# Contributing

## Workflow (Gitflow)

| Branch | Created from | Merged into |
| --- | --- | --- |
| `main` | permanent | approved releases only |
| `develop` | permanent | collects finished work for the next release |
| `feature/*` | `develop` | `develop` |
| `bugfix/*` | `develop` | `develop` |
| `docs/*`, `refactor/*` | `develop` | `develop` |
| `release/*` | `develop` | `main` and `develop` |
| `hotfix/*` | `main` | `main` and the active development line |

Never commit directly to `main` or `develop`.

## Starting a task

1. Make sure there is an issue with a goal and acceptance criteria.
2. Update `develop` and create a branch:
   ```bash
   git checkout develop
   git pull
   git checkout -b feature/12-user-login
   ```

## Branch names

Format: `type/issuenumber-short-description`, lowercase, with hyphens, in English.

Examples: `feature/12-user-login`, `bugfix/27-empty-export`, `docs/35-installation-guide`, `hotfix/61-login-error`. Release branches use the version number, for example `release/1.2.0`.

## Commit messages

Use [Conventional Commits](https://www.conventionalcommits.org/): `type(scope): short description`, in the imperative mood, without a trailing period.

Types: `feat`, `fix`, `docs`, `refactor`, `test`, `chore`.

Examples:

- `feat(notes): add note editing`
- `fix(auth): correct redirect after logout`
- `test(notes): check access without ownership`

Avoid vague messages such as `update` or `fix`. Never commit secrets, personal data or generated files.

## Pull requests

- Open a pull request to `develop` (or `main` for releases and hotfixes).
- Fill in the pull request template completely.
- Before requesting a review: tests pass, Pint passes, documentation is updated, no secrets or personal data.
- Merge with a merge commit (no squash or rebase merge) so branch history stays visible.
- Delete the branch after all required merges.

## Code review

- Every pull request to `main` or `develop` needs at least one approval from another developer.
- The reviewer checks functionality, readability, architecture, security, duplication, error handling and tests.
- Blocking comments must be resolved before merging. Substantial changes after approval require a new review.

## Releases

1. Create `release/x.y.z` from `develop`. Only fixes, tests, documentation and version changes are allowed on it.
2. Update `CHANGELOG.md`.
3. Merge into `main` and `develop` via pull requests.
4. Tag the release commit on `main`: `git tag vx.y.z && git push --tags`.

## Definition of done

A change is ready to merge when the acceptance criteria are met, all required checks pass, the review is approved and documentation, configuration and migrations are up to date.
