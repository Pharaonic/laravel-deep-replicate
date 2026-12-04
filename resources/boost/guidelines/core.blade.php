## Laravel Deep Replicate (pharaonic/laravel-deep-replicate)

Replicates a chosen Eloquent relationship graph into new, persisted records in one transaction, with an explicit `copy`, `reuse` or `skip` strategy per relation path. The `deep-replicate-development` skill holds the full API, lifecycle, limits and pitfalls; it is a Boost 2 addition, and Boost 1, the release for Laravel 10, installs this guideline only.

### Conventions

- Start from the model trait (`$model->deepReplicate(...)`, `Pharaonic\Laravel\DeepReplicate\Concerns\DeepReplicates`), the facade (`DeepReplicate::for($model)`) or the injected `DeepReplicator` service; all return a single-use `ReplicationBuilder`. Nothing is read or written until `replicate()` or `dryRun()`.
- At least one path must be `copy` or `reuse`; for a root-only copy use Laravel's own `replicate()`. Paths are flat dot paths (`items.options`); a nested `copy` implies its parents.
- `HasOne`, `HasMany`, `MorphOne` and `MorphMany` can be copied or skipped, never reused. Through relations and custom relation classes can only be skipped.
- Unselected foreign keys keep their original values, and unique columns are copied as is: set them with `with()`, `generate()` or `configure()`.
- Primary keys and the linking keys of selected relations are protected; changing one throws `ProtectedRelationshipAttributeException`.
- Every model of the graph must use the source model's connection. Selected relations are queried fresh unless `usingLoaded()` is called.
- Side effects (mail, jobs, files) belong in `afterCommit`; everything before the commit is rolled back on failure.

### Main features

@verbatim
<code-snippet name="Copy, reuse and skip relation paths" lang="php">
use Pharaonic\Laravel\DeepReplicate\Facades\DeepReplicate;

$result = DeepReplicate::for($order)
    ->copy('items', 'items.options')   // new items and options
    ->reuse('customer', 'items.product') // linked, not copied
    ->skip('payments')
    ->with(['status' => 'draft'])
    ->replicate();

$newOrder = $result->model();          // persisted root
$itemCopy = $result->map()->get($originalItem); // original => copy
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Configure a copied path and run work after the commit" lang="php">
use Pharaonic\Laravel\DeepReplicate\RelationRule;
use Pharaonic\Laravel\DeepReplicate\ReplicationResult;

$order->deepReplicate('items')
    ->generate('slug', fn () => Str::slug($order->number.'-'.Str::random(6)))
    ->configure('items', fn (RelationRule $rule) => $rule->exclude(['external_id']))
    ->afterCommit(fn (ReplicationResult $result) => NotifyOrderCopied::dispatch($result->model()->getKey()))
    ->replicate();
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Inspect the graph without writing" lang="php">
$plan = $order->deepReplicate('items.options')->dryRun();

$plan->relationships();   // ['items' => 'copy', 'items.options' => 'copy']
$plan->estimatedModels(); // copies + reused records
$plan->warnings();        // list of PlanningWarning
</code-snippet>
@endverbatim
