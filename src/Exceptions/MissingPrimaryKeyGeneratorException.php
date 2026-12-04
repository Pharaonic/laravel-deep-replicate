<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class MissingPrimaryKeyGeneratorException extends DeepReplicationException
{
    public static function for(string $modelClass, ?string $path, string $keyName): self
    {
        return new self(self::message('missing_primary_key_generator', ['model' => $modelClass, 'at' => self::at($path), 'key' => $keyName]));
    }
}
