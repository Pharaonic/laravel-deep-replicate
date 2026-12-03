<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class CrossConnectionReplicationException extends DeepReplicationException
{
    public static function for(string $modelClass, ?string $path, ?string $expected, ?string $actual): self
    {
        return new self(self::message('cross_connection', [
            'model' => $modelClass,
            'at' => self::at($path),
            'actual' => $actual ?? 'unnamed',
            'expected' => $expected ?? 'unnamed',
        ]));
    }
}
