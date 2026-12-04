<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class ConflictingIdentityStrategyException extends DeepReplicationException
{
    public static function for(string $modelClass, string $firstPath, string $first, string $secondPath, string $second): self
    {
        return new self(self::message('conflicting_identity_strategy', [
            'model' => $modelClass,
            'first' => $first,
            'first_at' => self::at($firstPath),
            'second' => $second,
            'second_at' => self::at($secondPath),
        ]));
    }
}
