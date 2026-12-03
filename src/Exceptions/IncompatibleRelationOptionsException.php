<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Exceptions;

final class IncompatibleRelationOptionsException extends DeepReplicationException
{
    public static function nestedUnder(string $parent, string $parentStrategy, string $path, string $strategy): self
    {
        return new self(self::message('nested_under', [
            'path' => $path,
            'strategy' => $strategy,
            'parent' => $parent,
            'parent_strategy' => $parentStrategy,
            'reason' => self::message($parentStrategy === 'skip' ? 'nested_under_skip' : 'nested_under_reuse'),
        ]));
    }

    public static function filterAndLoaded(string $path): self
    {
        return new self(self::message('filter_and_loaded', ['path' => $path]));
    }

    public static function optionOnStrategy(string $method, string $path, string $strategy): self
    {
        return new self(self::message('option_on_strategy', ['method' => $method, 'path' => $path, 'strategy' => $strategy]));
    }

    public static function pivotOption(string $method, string $path, string $relationClass): self
    {
        return new self(self::message('pivot_option', ['method' => $method, 'path' => $path, 'relation' => $relationClass]));
    }
}
