<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class ProtectedRelationshipAttributeException extends DeepReplicationException
{
    public static function for(string $modelClass, ?string $path, string $attribute, string $operation): self
    {
        return new self(self::message('protected_attribute', [
            'operation' => $operation,
            'attribute' => $attribute,
            'model' => $modelClass,
            'at' => self::at($path),
        ]));
    }

    public static function pivot(string $path, string $column): self
    {
        return new self(self::message('protected_pivot_column', ['column' => $column, 'path' => $path]));
    }
}
