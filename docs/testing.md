# Testing

This document describes how the application is tested (chapter 7 of the development standard).

## Running the tests

| What | Command |
| --- | --- |
| All tests | `./vendor/bin/sail artisan test` |
| Feature tests only | `./vendor/bin/sail artisan test tests/Feature` |
| Browser tests only | `./vendor/bin/sail artisan test tests/Browser` |
| With code coverage | `./vendor/bin/sail artisan test --coverage` |
| Code style | `./vendor/bin/sail bin pint --test` |

Requirements:

- The `testing` database exists (see the README).
- For browser tests, Playwright and Chromium are installed in the container (see "Browser tests" below).
- For coverage, `SAIL_XDEBUG_MODE=develop,debug,coverage` is set in `.env`.

Automated tests use fictional data and the separate `testing` database. They never touch development or production data. All automated tests run again in GitHub Actions on every pull request.

## Test types

| Type | Location | What is checked |
| --- | --- | --- |
| Feature / integration tests | `tests/Feature` | HTTP requests, validation, authorisation, database changes |
| Unit tests | `tests/Unit` | Small, isolated logic |
| Browser (end-to-end) tests | `tests/Browser` | Full user actions in a real browser, JavaScript errors, automated accessibility checks |
| Manual tests | this document | User actions and accessibility checks that are not automated |

Every feature has tests for the good flow and relevant bad flows (missing input, invalid values, insufficient rights).

## Browser tests

Browser tests use the Pest browser plugin, which runs Playwright with Chromium.

One-time setup (repeat after `sail down`, because the browser is installed in the container):

```bash
./vendor/bin/sail exec -u root laravel.test npx playwright install-deps chromium
./vendor/bin/sail npx playwright install chromium
```

`assertNoAccessibilityIssues()` runs an automated accessibility scan. It does not replace the manual checks below and is not a full accessibility audit.

## Code coverage

The minimum coverage threshold has not been decided yet (section 7.6 of the standard). Regardless of the total percentage, access control and data processing are always tested on content.

## Manual test cases

### MT-01 Create a note

| Item | Description |
| --- | --- |
| Feature | Notes: create |
| Preparation | Logged in as a user with no notes |
| Steps | 1. Go to `/notes`. 2. Enter a title and content. 3. Click "Save note". |
| Expected result | The note appears under "Your notes". |
| Actual result | |
| Tested by / date | |
| Status | Not tested |

### MT-02 Create a note without a title

| Item | Description |
| --- | --- |
| Feature | Notes: validation |
| Preparation | Logged in |
| Steps | 1. Go to `/notes`. 2. Leave the title empty, enter content. 3. Click "Save note". |
| Expected result | The note is not saved; the error "The title field is required." is shown below the title field; the content is kept. |
| Actual result | |
| Tested by / date | |
| Status | Not tested |

### MT-03 Notes of other users are not visible

| Item | Description |
| --- | --- |
| Feature | Notes: authorisation |
| Preparation | Two accounts (A and B), A has at least one note |
| Steps | 1. Log in as B. 2. Go to `/notes`. |
| Expected result | B does not see A's notes. |
| Actual result | |
| Tested by / date | |
| Status | Not tested |

### MT-04 Delete a note

| Item | Description |
| --- | --- |
| Feature | Notes: delete |
| Preparation | Logged in as a user with at least one note |
| Steps | 1. Go to `/notes`. 2. Click "Delete" for a note. |
| Expected result | The note disappears from the list. |
| Actual result | |
| Tested by / date | |
| Status | Not tested |

### MT-05 Accessibility of the notes page (W3C Easy Checks)

| Check | Expected result | Result |
| --- | --- | --- |
| Keyboard only | All fields and buttons can be reached and used with Tab, Shift+Tab and Enter | |
| Visible focus | The focused field or button is clearly visible | |
| Form labels | Every field has a visible label that is linked to the field | |
| Error messages | Errors are shown in text next to the field and are understandable | |
| Colour contrast | Text is readable in light and dark mode | |
| Text alternatives | Meaningful images have alternative text | |

Tested by / date:

## Open issues

| Issue | Impact | Follow-up |
| --- | --- | --- |
| Editing a note has no user interface yet; update is covered by feature tests only | Users cannot edit notes in the browser | Issue to be created |
| Minimum coverage threshold not decided | No automatic coverage gate in CI | To be decided with the team |
