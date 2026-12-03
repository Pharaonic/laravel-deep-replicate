<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

use Pharaonic\Laravel\DeepReplicate\Engine\Messages;
use RuntimeException;

/**
 * Base class for every failure raised by the package.
 *
 * Catch it to handle any deep replication failure. Messages name the model
 * class and the relation path involved and never include attribute values.
 * They are translated through the "deep-replicate" translation namespace.
 */
abstract class DeepReplicationException extends RuntimeException
{
    protected static function at(?string $path): string
    {
        return Messages::at($path);
    }

    /**
     * @param  array<string, string|int|float>  $replace
     */
    protected static function message(string $key, array $replace = []): string
    {
        return Messages::get($key, $replace);
    }
}
