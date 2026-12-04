---
name: deep-replicate-development
description: Duplicate Eloquent records together with a chosen part of their relationship graph using pharaonic/laravel-deep-replicate - copy, reuse and skip strategies per relation path, nested paths, pivots, attribute rules, loaded relations and filters, lifecycle callbacks, transactions, dry runs, limits and results. Use when code clones or duplicates a model with its relations, or calls deepReplicate(), DeepReplicate::for() or DeepReplicator.
---

# Laravel Deep Replicate development

`pharaonic/laravel-deep-replicate` builds on Eloquent's `replicate()`: it copies every selected model, links the copies to each other, recreates pivot rows and saves the whole graph in one transaction on the source model's connection.

## Setup

```bash
composer require pharaonic/laravel-deep-replicate
php artisan vendor:publish --tag=deep-replicate-translations   # optional: English and Arabic messages
```

The service provider and the `DeepReplicate` facade are auto-discovered. There is no configuration file and no migration. The trait is optional:

```php
use Pharaonic\Laravel\DeepReplicate\Concerns\DeepReplicates;

class Order extends Model
{
    use DeepReplicates;
}
```

## Entry points

All three return a new `ReplicationBuilder`, a single-use object: a second `replicate()`, or a `dryRun()` after `replicate()`, throws `BuilderAlreadyExecutedException`.

```php
use Pharaonic\Laravel\DeepReplicate\DeepReplicator;
use Pharaonic\Laravel\DeepReplicate\Facades\DeepReplicate;

$order->deepReplicate('items');                       // trait: the selection is required
$order->deepReplicate(['items' => 'copy', 'customer' => 'reuse', 'payments' => 'skip']);
DeepReplicate::for($order)->copy('items');             // facade
DeepReplicate::for($order, ['items', 'customer' => 'reuse']);
app(DeepReplicator::class)->for($order, ['items']);    // injected service
```

## Selecting paths

- `copy(...$paths)`, `reuse(...$paths)`, `skip(...$paths)`, or `relations(['path' => 'copy'|'reuse'|'skip'])`; list values are copied, strategy names are case-insensitive.
- At least one path must be `copy` or `reuse`, else `EmptyRelationshipSelectionException`. Preloading a relation never selects it.
- A nested path implies `copy` of its unselected parents (`copy('items.options')` copies `items`). A path under a skipped or reused path throws `IncompatibleRelationOptionsException`; one path with two strategies throws `ConflictingRelationshipRuleException`.
- `copy` creates new records linked to the new parent. `reuse` links the new parent to the existing records without changing them. `skip` runs no query; a foreign key already held by the copy is kept.

| Relation | copy | reuse | skip |
| --- | --- | --- | --- |
| `BelongsTo`, `MorphTo`, `BelongsToMany`, `MorphToMany`, `MorphedByMany` | yes | yes | yes |
| `HasOne`, `HasMany`, `MorphOne`, `MorphMany` | yes | `UnsupportedReuseException` | yes |
| `HasOneThrough`, `HasManyThrough`, custom relation classes | `UnsupportedRelationshipException` | `UnsupportedRelationshipException` | yes |

A path segment must be a public, non-static relation method declared by the model. Every model of the graph must use the source's connection (`CrossConnectionReplicationException`). Every source model must be saved (`UnsavedSourceModelException`).

## Attributes

The builder methods configure the root copy; `configure($path, fn (RelationRule $rule) => ...)` configures one copied path with the same methods plus `withoutEvents()` and `preserveTimestamps(bool)`.

```php
use Pharaonic\Laravel\DeepReplicate\RelationRule;
use Pharaonic\Laravel\DeepReplicate\ReplicationContext;

$order->deepReplicate('items')
    ->exclude(['external_ref'])                          // drop attributes
    ->with(['status' => 'draft'])                         // through mutators and casts
    ->generate('slug', fn (Order $source, ReplicationContext $context) => 'order-'.Str::random(8))
    ->transform(function (array $attributes, Order $source, ReplicationContext $context): array {
        $attributes['number'] .= '-COPY';                 // raw stored attributes

        return $attributes;
    })
    ->configure('items', fn (RelationRule $rule) => $rule->exclude(['external_id'])->with(['state' => 'pending']))
    ->replicate();
```

- Order per copy: Laravel `replicate()` (primary key, timestamps and unique id columns dropped), `exclude`, `with`, `generate`, `transform`, linking keys, `beforeModel`, insert.
- The primary key and the linking keys of selected relations are protected: changing one throws `ProtectedRelationshipAttributeException`. Foreign keys of unselected relations keep their original values and are yours to change with `with()`.
- Nothing is suffixed automatically: give unique columns (slug, SKU, email) a new value, or the insert fails and everything rolls back.
- Non-incrementing keys use the model's `uniqueIds()`/`newUniqueId()` (`HasUuids`, `HasUlids`); otherwise register `generate('<key>', ...)` or get `MissingPrimaryKeyGeneratorException`.
- Copies get new timestamps; `preserveTimestamps()` keeps the source values, `preserveSoftDelete()` keeps `deleted_at` (a soft-deleted source is restored on its copy otherwise).
- A model using the trait may return fallbacks from `protected function deepReplicationDefaults(): array` (`exclude`, `with`, `generate`, `transform`, `without_events`, `preserve_timestamps`, at the root and under `paths`). They never select a path; builder settings win.

## Pivots

`BelongsToMany`, `MorphToMany` and `MorphedByMany` paths recreate one new pivot row per source row, with every pivot column. `transformPivot($path, fn (array $attributes, $sourcePivot, ReplicationContext $context): array => ...)` changes the non-linking columns; `copyPivot()` only states the default. Custom `using()` pivot models are saved one by one with their events; plain pivot tables use batched inserts.

## Loaded relations, filters and scopes

- Selected relations are queried fresh with their constraints and global scopes; loaded relations are ignored.
- `usingLoaded($path, ...)` uses exactly the loaded relation on every parent of that path (each nested path listed and loaded), else `MissingLoadedRelationException`.
- `filter($path, fn ($query) => $query->where(...))` constrains one path's query; it cannot be combined with `usingLoaded()` on the same path.
- `withoutGlobalScopes()` removes every global scope from relation queries, tenant and authorization scopes included. Use it only when crossing them is intended.

## Lifecycle and events

| Callback | Runs | Receives |
| --- | --- | --- |
| `beforeReplicate` | once, before the first write, inside the transaction | `ReplicationContext` |
| `beforeModel` | per copy, before its insert | original, copy, context |
| `afterModel` | per copy, after all inserts, links and pivots | original, copy, context |
| `afterReplicate` | once, before the commit | `ReplicationResult`, context |
| `afterCommit` | once, after the outermost transaction commits | `ReplicationResult` |

- `ReplicationContext` has `root()`, `replica()`, `path()`, `depth()` and `connectionName()`.
- An exception before the commit rolls everything back; an exception in `afterCommit` is thrown, but the data stays committed.
- Model events fire on every copy (`replicating`, `saving`, `creating`, `created`, `saved`) and `retrieved` on planned records. `withoutEvents()` (builder) or `RelationRule::withoutEvents()` (one path) silences them through `Model::withoutEvents()`. A listener returning `false` throws `ReplicationCancelledException`.

## Transactions, dry runs and results

- `replicate()` runs in one transaction (a savepoint inside yours), attempted once: deadlocks are not retried because callbacks are not idempotent. Database errors are rethrown as the original `QueryException`.
- `dryRun()` returns a `ReplicationPlan` (`relationships()`, `stats()`, `estimatedModels()`, `estimatedPivotRows()`, `warnings()` as `PlanningWarning` with `code()`, `path()`, `message()`: `global_scopes_removed`, `missing_target`, `unloaded_pivot_columns`). It writes nothing and fires no events or callbacks.
- `ReplicationResult`: `model()` (the persisted root, relations not loaded), `map()` (`get($original)`, `has()`, `isReused()`, `all()`, `reused()`) and `stats()` (`copiedModels()`, `reusedModels()`, `skippedRelationships()`, `pivotRowsCreated()`, `maxDepthReached()`, `durationMs()`, `toArray()`).
- Limits: `maxDepth(10)`, `maxModels(10000)`, `maxPivotRows(50000)`, `chunk(500)` by default; exceeding one throws `ReplicationLimitExceededException` before the first write.

## Pitfalls

- A retained foreign key points to the original record, possibly another tenant's data: select the relation as `copy` or override the key with `with()`.
- A record reached through two copy paths is copied once; one copied and reused throws `ConflictingIdentityStrategyException`.
- A foreign key cycle is broken by inserting a `NULL` first; a `NOT NULL` cycle column throws `UnresolvableForeignKeyCycleException`.
- Files and external resources referenced by attributes are not copied: copy them in `afterCommit`.
- Every exception extends `Pharaonic\Laravel\DeepReplicate\Exceptions\DeepReplicationException` (a `RuntimeException`); messages are translated through `deep-replicate::messages`.

## Testing

- Start with `dryRun()` on seeded data and assert `relationships()`, `estimatedModels()` and `warnings()`.
- Assert the result through `$result->model()`, `$result->map()->get($original)` and `$result->stats()`, and check that the originals are unchanged.
- `afterCommit` follows Laravel's after-commit handling in tests: with `RefreshDatabase` the test's transaction does not count, so the callback runs when the replication commits (an in-memory SQLite database opens no test transaction on Laravel 10). Inside a transaction the test opens, it runs when that transaction commits on Laravel 10.26 and later; earlier 10.x releases drop it.
