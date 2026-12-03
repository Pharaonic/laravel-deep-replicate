<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

use Illuminate\Database\Eloquent\Relations\HasManyThrough;

final class UnsupportedRelationshipException extends DeepReplicationException
{
    public static function for(string $modelClass, string $path, string $relationClass): self
    {
        $hint = is_a($relationClass, HasManyThrough::class, true)
            ? 'unsupported_relationship_through'
            : 'unsupported_relationship_supported';

        return new self(self::message('unsupported_relationship', [
            'path' => $path,
            'model' => $modelClass,
            'relation' => $relationClass,
            'hint' => self::message($hint),
        ]));
    }
}
