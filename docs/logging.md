# Logging

This document describes what the application logs and how (chapter 10 of the development standard).

## Per environment

| Setting | Development | Testing (CI) | Production |
| --- | --- | --- | --- |
| `APP_DEBUG` | `true` | `true` | `false` |
| `LOG_CHANNEL` | `stack` | `stack` | `stack` |
| `LOG_STACK` | `single` | `single` | `daily` |
| `LOG_LEVEL` | `debug` | `debug` | `warning` |
| `LOG_DAILY_DAYS` | n/a | n/a | `14` (to be agreed with IKDB) |

Logs are written to `storage/logs/`. In production, `APP_DEBUG=false` makes sure error details are never shown to users.

## Debug logging during development

Temporary debug output (`dump()`, `dd()`, `Log::debug()`, `console.log`) is allowed during development. Before a pull request is merged, the developer removes debug output that is not needed for maintenance. The reviewer checks this as part of the code review.

## Events logged in production

| Event | Level | How |
| --- | --- | --- |
| Unhandled exceptions | `error` | Automatically by Laravel |
| Failed login attempts | `warning` | Listener on the `Illuminate\Auth\Events\Failed` event (see below) |
| Denied authorisation (403) | `warning` | To be added when needed |
| Errors in external services | `error` | Not applicable yet (no external services) |
| Deployments | `info` | Recorded in the deployment log (`docs/deployment.md`) |

Failed login attempts are logged in `app/Providers/AppServiceProvider.php`:

```php
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

public function boot(): void
{
    Event::listen(Failed::class, function (Failed $event) {
        Log::warning('Failed login attempt', [
            'user_id' => $event->user?->id,
            'ip' => request()->ip(),
        ]);
    });
}
```

The email address that was entered is deliberately not logged.

## Sensitive data

Never log:

- passwords, API keys, tokens, session secrets or other credentials;
- two-factor secrets or recovery codes;
- the content of notes;
- full request bodies from forms.

Personal data is only logged when it is needed for the purpose above. A technical identifier (`user_id`) is used where possible. IP addresses are personal data; they are kept only as long as the log retention period (see `docs/privacy.md`).

## Access and retention

| Item | Arrangement |
| --- | --- |
| Where logs are stored | `storage/logs/` on the server (to be agreed with IKDB) |
| Who can read them | Technical administrator (to be appointed) |
| Retention | 14 days via the `daily` channel (to be agreed with IKDB) |
| Monitoring | To be agreed with IKDB |

## Check before handover

- [ ] No unnecessary debug output in the code
- [ ] No sensitive data in log messages
- [ ] Production settings from the table above are documented for the hosting environment
