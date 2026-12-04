<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class UnsupportedReuseException extends DeepReplicationException
{
    public static function for(string $modelClass, string $path, string $relationClass): self
    {
        return new self(self::message('unsupported_reuse', ['path' => $path, 'model' => $modelClass, 'relation' => $relationClass]));
    }
}
