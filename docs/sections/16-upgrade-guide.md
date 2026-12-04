## Upgrade Guide

### From 11.0 to 11.1

No code changes are needed.

- Exception messages are now translated. The English text is unchanged; an application running in Arabic gets Arabic messages, and an application with another locale falls back to its `fallback_locale` and then to English. If you compare exception messages in your own tests, run them in English or compare against `__('deep-replicate::messages.<key>', [...])`.
- The translation files can be published with `php artisan vendor:publish --tag=deep-replicate-translations` to override any message.

### Moving to another Laravel line

Every line carries the same API. Require the line that matches your Laravel major (`^7.0` for Laravel 7, and so on). The only behavior difference is listed in [Compatibility](#compatibility): `afterCommit` inside your own transaction needs Laravel 8 or later.
