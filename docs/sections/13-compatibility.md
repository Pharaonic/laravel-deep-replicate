## Compatibility

Every Laravel major has its own release line with the same package API. Versions are `N.minor.patch`, where `N` is the Laravel major.

| Line | PHP | Laravel | Status |
| --- | --- | --- | --- |
| 6.x | 8.0 | 6.20+ | Tested with lowest and highest dependencies on PHP 8.0. |
| 7.x | 8.0 | 7.30+ | Tested with lowest and highest dependencies on PHP 8.0. |
| 8.x | 8.0, 8.1 | 8.75+ | Tested with lowest and highest dependencies on PHP 8.0 and 8.1. |
| 9.x | 8.0 to 8.2 | 9.33+ | Tested with lowest and highest dependencies on PHP 8.0, 8.1 and 8.2. |
| 10.x | 8.1 to 8.3 | 10.0+ | Tested with lowest and highest dependencies on PHP 8.1, 8.2 and 8.3. |
| 11.x | 8.2 to 8.4 | 11.0+ | Tested with lowest and highest dependencies on PHP 8.2, 8.3 and 8.4. |

Further lines (12.x and 13.x) are opened one at a time, in order, each tested on every PHP version its Laravel major supports, up to PHP 8.5.

:::warning End-of-life frameworks
Laravel 11 no longer receives security fixes. This line is maintained for applications that still run it, but the framework release, and its advisories, are your application's choice.
:::

### Version-specific behavior

| Feature | Laravel 6 and 7 | Laravel 8 and later |
| --- | --- | --- |
| `afterCommit` inside your own transaction | Throws `AfterCommitUnavailableException` before writing. | Waits for your outermost commit. |
| Native UUID and ULID keys | Laravel 6 has no `HasUuids`; register a generator or define `uniqueIds()` and `newUniqueId()` yourself. | `HasUuids` and `HasUlids` (9.30+) are used automatically. |

The databases tested are SQLite with foreign keys enforced and, in CI, MySQL 8.0, MariaDB 11 and PostgreSQL 16, with lowest and highest dependencies.
