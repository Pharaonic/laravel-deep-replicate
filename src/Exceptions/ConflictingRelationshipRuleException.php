<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class ConflictingRelationshipRuleException extends DeepReplicationException
{
    public static function for(string $path, string $first, string $second): self
    {
        return new self(self::message('conflicting_relationship_rule', ['path' => $path, 'first' => $first, 'second' => $second]));
    }
}
