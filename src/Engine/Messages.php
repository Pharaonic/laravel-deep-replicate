<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Engine;

use Illuminate\Container\Container;
use Illuminate\Contracts\Translation\Translator;

/**
 * Resolves the package's messages through Laravel's translator, in the
 * application's current locale, under the "deep-replicate" namespace.
 *
 * Messages are resolved when they are thrown, never cached, so a locale
 * change or an application override applies to the next message.
 *
 * @internal
 */
final class Messages
{
    public const TRANSLATION_NAMESPACE = 'deep-replicate';

    /**
     * @param  array<string, string|int|float>  $replace
     */
    public static function get(string $key, array $replace = []): string
    {
        $replace = array_map('strval', $replace);
        $id = self::TRANSLATION_NAMESPACE.'::messages.'.$key;
        $container = Container::getInstance();

        if ($container->bound('translator')) {
            $translator = $container->make('translator');

            if ($translator instanceof Translator) {
                $line = $translator->get($id, $replace);

                if (is_string($line) && $line !== $id) {
                    return $line;
                }
            }
        }

        // No translator (or no line for the key): fall back to the English file.
        /** @var array<string, string> $lines */
        $lines = require __DIR__.'/../../resources/lang/en/messages.php';
        $line = $lines[$key] ?? $key;

        $pairs = [];

        foreach ($replace as $name => $value) {
            $pairs[':'.$name] = $value;
        }

        return strtr($line, $pairs);
    }

    /**
     * The location of a node: the root model or a relation path.
     */
    public static function at(?string $path): string
    {
        return $path === null || $path === '' ? self::get('at_root') : self::get('at_path', ['path' => $path]);
    }

    /**
     * A user-supplied value as shown in a message: the string itself, or its type.
     */
    public static function shown(mixed $value): string
    {
        return is_string($value) ? self::get('shown_value', ['value' => $value]) : self::get('shown_type', ['type' => get_debug_type($value)]);
    }
}
