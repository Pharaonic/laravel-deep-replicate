## Installation

Install the package with Composer. Laravel discovers the service provider and the `DeepReplicate` facade automatically.

### Requirements

- PHP 8.3, 8.4, 8.5 or 8.6
- Laravel 13.0 or newer within 13.x (`illuminate/database`, `illuminate/support`, `illuminate/container`, `illuminate/contracts`)

Each Laravel major has its own release line with the same API. Pick the line that matches your application (see [Compatibility](#compatibility)).

### Composer Installation

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-deep-replicate
```

There is no configuration file to publish and no migration to run.

### Translations (optional)

Exception messages are translated in English and Arabic under the `deep-replicate` namespace and follow your application's locale. Publish them to override a message:

```bash title="Terminal" no-line-numbers
php artisan vendor:publish --tag=deep-replicate-translations
```

The files land in `lang/vendor/deep-replicate/{locale}/messages.php`. The `pharaonic`, `laravel-deep-replicate` and `pharaonic-translations` tags publish the same files.

### Add the trait (optional)

The trait adds `deepReplicate()` to a model. The facade and the `DeepReplicator` service work on any model without it.

```php title="app/Models/Order.php"
use Illuminate\Database\Eloquent\Model;
use Pharaonic\Laravel\DeepReplicate\Concerns\DeepReplicates;

class Order extends Model
{
    use DeepReplicates;
}
```

:::success Installation Complete
You're all set. Select the relations to copy and call `replicate()`.
:::
