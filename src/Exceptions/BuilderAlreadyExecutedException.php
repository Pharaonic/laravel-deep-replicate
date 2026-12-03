<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class BuilderAlreadyExecutedException extends DeepReplicationException
{
    public static function for(string $modelClass): self
    {
        return new self(self::message('builder_already_executed', ['model' => $modelClass]));
    }
}
