# ADR 0001: Livewire starter kit

- **Date:** 2026-11-09
- **Status:** Accepted

## Context

Section 4.1 of the development standard requires using the framework's own authentication solution through an official starter kit.

## Decision

We use the official Livewire starter kit (Livewire 4, Flux UI, Laravel Fortify), installed with `laravel new --livewire`.

## Alternatives considered

- **React or Vue starter kit:** requires maintaining a separate JavaScript frontend stack via Inertia, which the project does not need.

## Rationale

- Everything is written in PHP and Blade, which keeps the stack small and helps maintenance and handover (chapter 11).
- Includes login, registration, password reset, email verification, two-factor authentication and passkeys (ISO 27001 control 8.5).

## Consequences

- `composer create-project laravel/livewire-starter-kit` installs an older kit version; new projects must be created with the Laravel installer.
