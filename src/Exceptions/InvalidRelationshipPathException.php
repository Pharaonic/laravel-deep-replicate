<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

use Pharaonic\Laravel\DeepReplicate\Engine\Messages;

final class InvalidRelationshipPathException extends DeepReplicationException
{
    public static function syntax(mixed $path): self
    {
        return new self(self::message('invalid_path', ['shown' => Messages::shown($path)]));
    }

    /**
     * @param  string  $reason  an already translated reason
     */
    public static function notARelation(string $modelClass, string $path, string $reason): self
    {
        return new self(self::message('not_a_relation', ['path' => $path, 'model' => $modelClass, 'reason' => $reason]));
    }

    public static function unknownMorphType(string $modelClass, string $path, string $type): self
    {
        return new self(self::message('unknown_morph_type', ['path' => $path, 'model' => $modelClass, 'type' => $type]));
    }

    public static function notSelected(string $method, string $path): self
    {
        return new self(self::message('not_selected', ['method' => $method, 'path' => $path]));
    }
}
