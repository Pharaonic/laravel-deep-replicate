<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class ReplicationLimitExceededException extends DeepReplicationException
{
    public static function depth(string $path, int $depth, int $limit): self
    {
        return new self(self::message('limit_depth', ['path' => $path, 'depth' => $depth, 'limit' => $limit]));
    }

    public static function models(int $limit, string $path): self
    {
        return new self(self::message('limit_models', ['limit' => $limit, 'path' => $path]));
    }

    public static function pivotRows(int $limit, string $path): self
    {
        return new self(self::message('limit_pivot_rows', ['limit' => $limit, 'path' => $path]));
    }
}
