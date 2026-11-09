# ADR 0002: Laravel Sail for the local development environment

- **Date:** 2026-11-09
- **Status:** Accepted

## Context

Section 1.2 of the development standard requires Docker and Docker Compose for a repeatable local development environment.

## Decision

We use Laravel Sail, which provides a Docker Compose setup with an application container and a MySQL 8.4 container. The Dockerfiles are published into the repository.

## Alternatives considered

- **Custom Dockerfile and Compose file:** more control, but more maintenance for the same result.
- **Local PHP and MySQL installation:** not repeatable across developers.

## Rationale

- Official Laravel tooling with documentation and updates.
- Every developer starts the same services with the same configuration.

## Consequences

- Image versions in `compose.yaml` must be pinned (no `latest`).
- The automatic script that creates the `testing` database fails on our macOS setup. The database is created manually; this step is described in the README.
- The local environment does not determine the production setup (chapter 9).
