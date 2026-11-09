# Privacy

This document records which personal data the application processes and how (chapter 12 of the development standard).

> This is a test repository with fictional data. Before real use, the responsible organisation and the privacy officer must confirm the choices below.

## Responsibility

| Role | Name |
| --- | --- |
| Controller (responsible organisation) | To be confirmed (e.g. Avans / IKDB) |
| Privacy contact within the project | `<name>` |
| Data protection officer (DPO) | To be involved when needed |

## Personal data processed

| Data | Where stored | Purpose | Shared with |
| --- | --- | --- | --- |
| Name | `users` table | Showing the user's name in the application | Nobody |
| Email address | `users` table | Logging in, password reset, email verification | Mail provider (when configured) |
| Password (hashed) | `users` table | Authentication | Nobody |
| Two-factor secret and recovery codes (encrypted) | `users` table | Two-factor authentication | Nobody |
| Passkey public keys | `passkeys` table | Passwordless login | Nobody |
| IP address and browser (user agent) | `sessions` table | Keeping the user logged in, security | Nobody |
| IP address and user ID on failed login | Log files | Security and incident investigation | Nobody |
| Content of notes | `notes` table | Core functionality; may contain personal data entered by the user | Nobody |

No special categories of personal data (such as health data) are processed. Users should not enter these in notes.

## Legal basis

To be decided by the controller per purpose (GDPR Art. 6). Consent is not used.

## Informing users

Before real use, a privacy statement is required (GDPR Art. 12–14) describing the data, purposes, legal basis, retention periods, recipients and contact details.

## Data subject rights

| Right | How it is supported |
| --- | --- |
| Access | Manual: the administrator exports the user's data on request |
| Rectification | The user changes name and email under Settings → Profile |
| Erasure | The user deletes their account under Settings → Profile; notes are removed via the foreign key |
| Data portability | Manual export on request |
| Objection / restriction | Handled by the controller |

Requests are handled within the legal deadline (one month).

## Access and security

- Only logged-in users can use the application; each user only sees their own notes (`NotePolicy`).
- Passwords are hashed; two-factor secrets are encrypted.
- Production uses HTTPS and a database account with limited rights.
- Personal data must not end up in Git, test data, screenshots, AI prompts or logs (chapters 6, 7, 8 and 10).

## Retention periods

| Data | Retention |
| --- | --- |
| Account and notes | Until the user deletes the account, or to be decided by the controller |
| Sessions | Until logout or session expiry |
| Log files | 14 days (`daily` channel, to be agreed) |
| Backups | According to the backup arrangements in `docs/deployment.md` |

Deleted data may still exist in backups until those expire. After restoring a backup, deleted accounts must be removed again.

## External parties

| Party | Role | Data | Agreement |
| --- | --- | --- | --- |
| Hosting party | Processor | All data in the database and logs | Data processing agreement via IKDB |
| Mail provider | Processor (when configured) | Name, email address | To be arranged |

## Privacy risk assessment

The application processes a limited set of ordinary personal data, without profiling, special categories or vulnerable groups. Based on this, a DPIA is probably not required. The controller confirms this assessment before real use and reassesses it when features or data change.

## Data breaches

Report a possible data breach immediately to `<contact>`, even if not all details are known. The controller decides whether the Dutch Data Protection Authority (Autoriteit Persoonsgegevens) must be notified, within 72 hours of discovery where required. Breaches are recorded in the data breach register.
