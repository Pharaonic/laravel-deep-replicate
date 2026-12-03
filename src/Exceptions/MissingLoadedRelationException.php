<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class MissingLoadedRelationException extends DeepReplicationException
{
    public static function for(string $modelClass, string $path): self
    {
        return new self(self::message('missing_loaded_relation', ['path' => $path, 'model' => $modelClass]));
    }
}
