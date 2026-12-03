<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

use Throwable;

final class UnresolvableForeignKeyCycleException extends DeepReplicationException
{
    /**
     * @param  list<string>  $columns
     */
    public static function for(string $modelClass, ?string $path, array $columns, ?Throwable $previous = null): self
    {
        return new self(
            self::message('foreign_key_cycle', ['model' => $modelClass, 'at' => self::at($path), 'columns' => implode(', ', $columns)]),
            0,
            $previous
        );
    }
}
