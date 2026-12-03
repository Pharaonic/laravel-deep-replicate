<?php

declare(strict_types=1);

use Illuminate\Container\Container;
use Pharaonic\Laravel\DeepReplicate\Engine\Messages;

test('without a translator the english lines are used', function () {
    $previous = Container::getInstance();
    Container::setInstance(new Container);

    try {
        expect(Messages::at(null))->toBe('the root model');
        expect(Messages::at('items.options'))->toBe('path [items.options]');
        expect(Messages::get('positive_integer', ['method' => 'maxDepth', 'value' => 0]))
            ->toBe('maxDepth() expects a positive integer, 0 given.');
        expect(Messages::get('defaults_option_array', ['where' => 'root', 'key' => 'exclude']))
            ->toBe('deepReplicationDefaults() root.exclude must be an array.');
    } finally {
        Container::setInstance($previous);
    }
});
