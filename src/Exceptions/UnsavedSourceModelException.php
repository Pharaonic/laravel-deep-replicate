<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class UnsavedSourceModelException extends DeepReplicationException
{
    public static function for(string $modelClass, ?string $path = null): self
    {
        return new self(self::message('unsaved_source', ['model' => $modelClass, 'at' => self::at($path)]));
    }
}
