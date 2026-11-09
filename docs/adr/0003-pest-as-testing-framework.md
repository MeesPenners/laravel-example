# ADR 0003: Pest as testing framework

- **Date:** 2026-11-09
- **Status:** Accepted

## Context

Section 7.2 of the development standard allows PHPUnit or Pest for Laravel projects.

## Decision

We use Pest for all automated tests. Existing PHPUnit-style tests from the starter kit were converted to Pest syntax with the Pest Drift plugin, so the repository uses one consistent style.

## Alternatives considered

- **PHPUnit:** fully supported, but more verbose class-based syntax.

## Rationale

- Shorter, readable tests.
- Runs on PHPUnit underneath, so Laravel's testing helpers and coverage work unchanged.

## Consequences

- New tests are written as `it(...)` / `test(...)` functions without classes.
- `tests/Pest.php` applies `RefreshDatabase` to feature tests.
