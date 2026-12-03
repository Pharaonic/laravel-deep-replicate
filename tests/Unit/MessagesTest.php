<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Tests\Unit;

use Illuminate\Container\Container;
use Pharaonic\Laravel\DeepReplicate\Engine\Messages;
use PHPUnit\Framework\TestCase;

class MessagesTest extends TestCase
{
    public function test_without_a_translator_the_english_lines_are_used(): void
    {
        $previous = Container::getInstance();
        Container::setInstance(new Container);

        try {
            $this->assertSame('the root model', Messages::at(null));
            $this->assertSame('path [items.options]', Messages::at('items.options'));
            $this->assertSame(
                'maxDepth() expects a positive integer, 0 given.',
                Messages::get('positive_integer', ['method' => 'maxDepth', 'value' => 0])
            );
            $this->assertSame(
                'deepReplicationDefaults() root.exclude must be an array.',
                Messages::get('defaults_option_array', ['where' => 'root', 'key' => 'exclude'])
            );
        } finally {
            Container::setInstance($previous);
        }
    }
}
