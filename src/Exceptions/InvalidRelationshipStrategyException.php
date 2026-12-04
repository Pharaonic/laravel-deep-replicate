<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

use Pharaonic\Laravel\DeepReplicate\Engine\Messages;

final class InvalidRelationshipStrategyException extends DeepReplicationException
{
    public static function for(string $path, mixed $strategy): self
    {
        return new self(self::message('invalid_strategy', ['shown' => Messages::shown($strategy), 'path' => $path]));
    }
}
