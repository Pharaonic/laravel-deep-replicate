<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class ReplicationCancelledException extends DeepReplicationException
{
    public static function for(string $modelClass, ?string $path): self
    {
        return new self(self::message('replication_cancelled', ['model' => $modelClass, 'at' => self::at($path)]));
    }
}
