# Changelog

All notable changes to this project are documented here.

## 13.2.0 - 2026-12-04

### Added

- Supports PHP 8.6. The internal `Engine\Messages` constant is renamed from `NAMESPACE`, a class constant name PHP 8.6 deprecates, to `TRANSLATION_NAMESPACE`; the translation namespace stays `deep-replicate`.
- Laravel Boost resources: a `resources/boost/guidelines/core.blade.php` guideline and a `deep-replicate-development` skill, installed into your coding agent by `php artisan boost:install`. The docs have an AI Ready section.

### Fixed

- The troubleshooting guide no longer says `afterCommit` never runs in tests using `RefreshDatabase`. The test's transaction does not count, as for Laravel's own after-commit callbacks: the callback runs when the replication commits, or when a transaction the test opens commits. A test using `RefreshDatabase` covers it.

## 13.1.0 - 2026-12-04

### Added

- English and Arabic translations of every package message under the `deep-replicate` namespace, following the application's locale, publishable with the `pharaonic`, `laravel-deep-replicate`, `pharaonic-translations` and `deep-replicate-translations` tags.
- An upgrade guide in the documentation.

### Fixed

- A failed insert is reported as `UnresolvableForeignKeyCycleException` only when the driver itself reports a NOT NULL violation of a deferred cycle column (SQLSTATE and driver code, column matched in the driver text). It no longer reads the exception message, whose SQL bindings could contain the same words and turn another failure, such as a unique violation, into a misleading cycle error.

### Changed

- Exception messages are resolved through Laravel's translator when they are thrown; the English text is unchanged.
- Internal relation-handler traits and interface moved to `Concerns\` and `Contracts\`; both remain internal.
- Every test file declares strict types, and CI runs the staged build with the suite on SQLite, MySQL 8.0, MariaDB 11 and PostgreSQL 16 inside one fail-fast matrix and a final quality gate.

### Compatibility

- No public API change. Code that compares exception messages now sees Arabic text when the application locale is `ar`.
- MariaDB 11.6+ (snapshot isolation) is covered: the package never writes or locks a source record, so a concurrent change to one does not abort a replication (regression test added).

## 13.0.0 - 2026-11-12

### Compatibility

- Laravel 13.0+ on PHP 8.3, 8.4 and 8.5.
- The same API and behavior as 12.0.0.
- The test suite runs on Pest 4 and PHPUnit 12.

## 12.0.0 - 2026-11-12

### Compatibility

- Laravel 12.0+ on PHP 8.2, 8.3, 8.4 and 8.5.
- The same API and behavior as 11.0.0.
- The test suite runs on Pest 3 or 4 and PHPUnit 11 or 12.

## 11.0.0 - 2026-11-12

### Compatibility

- Laravel 11.0+ on PHP 8.2, 8.3 and 8.4.
- The same API and behavior as 10.0.0. The relation types in the PHPDoc carry the Laravel 11 generics.
- The test suite runs on Pest 3 and PHPUnit 11.

## 10.0.0 - 2026-11-12

### Compatibility

- Laravel 10.0+ on PHP 8.1, 8.2 and 8.3.
- The same API and behavior as 9.0.0.

## 9.0.0 - 2026-11-12

### Compatibility

- Laravel 9.33+ on PHP 8.0, 8.1 and 8.2. 9.33 is the first 9.x release that requires a Carbon release working on PHP 8.2.
- The same API and behavior as 8.0.0. Models using `HasUuids` or `HasUlids` (9.30+) get new unique ids automatically.

## 8.0.0 - 2026-11-12

### Compatibility

- Laravel 8.75+ on PHP 8.0 and 8.1.
- The same API as 7.0.0. `afterCommit` inside a caller's transaction now waits for the outermost commit through `Connection::afterCommit()`, instead of throwing `AfterCommitUnavailableException`.

## 7.0.0 - 2026-11-12

### Compatibility

- Laravel 7.30+ on PHP 8.0.
- The same API and behavior as 6.0.0, including `AfterCommitUnavailableException` for `afterCommit` inside a caller's transaction (Laravel 8 adds the native support).
- The test suite runs on Pest.

## 6.0.0 - 2026-11-12

### Added

- `ReplicationBuilder`, reached through the `DeepReplicates` model trait (`deepReplicate()`), the `DeepReplicate` facade (`DeepReplicate::for()`) and the `DeepReplicator` service.
- `copy`, `reuse` and `skip` strategies per relation path, as positional paths, `relations()` arrays or fluent methods, with nested dot paths and implied parent copies.
- Replication of HasOne, HasMany, BelongsTo, BelongsToMany, MorphOne, MorphMany, MorphTo, MorphToMany and MorphedByMany relations. Through relations and custom relation classes are rejected unless skipped.
- One copy per original record across all paths (identity map), cycles resolved to the new root, dependency-ordered inserts, and NULL-then-update links for nullable foreign key cycles.
- Pivot rows recreated one per source row, with every pivot column, custom `using()` pivot models, morph types, new or preserved timestamps, and `transformPivot()`.
- Root and per-path attribute rules: `exclude()`, `with()`, `generate()`, `transform()`, `configure()` with `RelationRule`, and `deepReplicationDefaults()` fallbacks for selected paths.
- Protected primary and linking keys, native unique id regeneration (`uniqueIds()` / `newUniqueId()`), `preserveTimestamps()` and `preserveSoftDelete()`.
- Fresh relation queries by default, `usingLoaded()`, `filter()` and `withoutGlobalScopes()`.
- Lifecycle callbacks `beforeReplicate`, `beforeModel`, `afterModel`, `afterReplicate` and `afterCommit`, Eloquent events on by default, and global or per-path `withoutEvents()`.
- Single-connection transactional execution, read-only `dryRun()` returning a `ReplicationPlan`, and `ReplicationResult` with `model()`, `map()` and `stats()`.
- `maxDepth()`, `maxModels()`, `maxPivotRows()` and `chunk()` limits, enforced before the first write.
- A `DeepReplicationException` hierarchy with one exception per failure.
- PHPUnit suite on SQLite with foreign keys enforced, configurable for MySQL and PostgreSQL, with query-budget performance tests.
- Package documentation in `docs/` for pharaonic.dev.
