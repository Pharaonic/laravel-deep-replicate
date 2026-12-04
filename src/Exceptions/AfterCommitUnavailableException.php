<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class AfterCommitUnavailableException extends DeepReplicationException
{
    public static function for(?string $connection): self
    {
        return new self(self::message('after_commit_unavailable', ['connection' => $connection ?? 'unnamed']));
    }
}
