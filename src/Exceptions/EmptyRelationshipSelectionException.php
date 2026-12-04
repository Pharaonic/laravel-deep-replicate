<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class EmptyRelationshipSelectionException extends DeepReplicationException
{
    public static function for(string $modelClass): self
    {
        return new self(self::message('empty_selection', ['model' => $modelClass]));
    }
}
