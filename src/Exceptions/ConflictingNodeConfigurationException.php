<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class ConflictingNodeConfigurationException extends DeepReplicationException
{
    public static function configuration(string $modelClass, string $firstPath, string $secondPath): self
    {
        return new self(self::message('conflicting_node_configuration', [
            'model' => $modelClass,
            'first_at' => self::at($firstPath),
            'second_at' => self::at($secondPath),
        ]));
    }

    public static function link(string $modelClass, string $column, string $firstPath, string $secondPath): self
    {
        return new self(self::message('conflicting_node_link', [
            'model' => $modelClass,
            'column' => $column,
            'first_at' => self::at($firstPath),
            'second_at' => self::at($secondPath),
        ]));
    }
}
