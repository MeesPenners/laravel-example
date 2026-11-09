<!--
Pull request title: use the same style as a commit message (Conventional Commits).
Example: feat(notes): add note editing
-->

## What changed and why?

<!-- Briefly describe the change and the reason for it. -->

## Issue

Closes #

## Target branch

- [ ] `develop`
- [ ] `main` (release or hotfix only)
- [ ] `release/*`

## Tests performed

<!-- Which tests did you run and what was the result? -->

- [ ] `./vendor/bin/sail artisan test` passes
- [ ] New or changed functionality has tests for the good flow and bad flow
- [ ] Tested manually (describe below)

**Results / notes:**

## Impact on other parts

<!-- Impact on APIs, configuration, database or other parts. Write "None" if not applicable. -->

- **API:**
- **Configuration / `.env`:**
- **Database:**
- **Other:**

## Installation or migration steps

<!-- For example: `./vendor/bin/sail artisan migrate`, a new .env variable, `npm run build`. Write "None" if not applicable. -->

## Known limitations and follow-up actions

<!-- What doesn't work yet or has been deliberately postponed? Link to an issue where possible. -->

## Screenshots

<!-- Only for visible changes. -->

## Checklist before review

- [ ] The code builds and the relevant tests pass
- [ ] `./vendor/bin/sail bin pint --test` reports no errors
- [ ] Documentation is updated (README, `docs/`, CHANGELOG)
- [ ] No secrets or personal data in code, commits or screenshots
- [ ] Commit messages follow Conventional Commits
- [ ] The branch is up to date with the target branch
