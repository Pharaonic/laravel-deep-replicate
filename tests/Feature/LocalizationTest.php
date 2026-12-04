<?php

declare(strict_types=1);

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\DeepReplicate\DeepReplicateServiceProvider;
use Pharaonic\Laravel\DeepReplicate\Exceptions\EmptyRelationshipSelectionException;
use Pharaonic\Laravel\DeepReplicate\Exceptions\InvalidRelationshipPathException;
use Pharaonic\Laravel\DeepReplicate\Facades\DeepReplicate;
use Pharaonic\Laravel\DeepReplicate\Tests\Fixtures\Models\Order;

test('messages are english by default', function () {
    $exception = $this->assertThrown(EmptyRelationshipSelectionException::class, function () {
        DeepReplicate::for($this->seedOrder())->replicate();
    });

    expect($exception->getMessage())->toBe(
        'Deep replication of ['.Order::class.'] needs at least one relation path selected as copy or reuse. '
        .'Skip-only or empty selections are rejected; use Model::replicate() to copy the model alone.'
    );
});

test('messages follow the current locale on every throw', function () {
    $order = $this->seedOrder();
    $messages = [];

    foreach (['ar', 'en', 'ar'] as $locale) {
        $this->app->setLocale($locale);
        $messages[] = $this->assertThrown(InvalidRelationshipPathException::class, function () use ($order) {
            DeepReplicate::for($order)->copy('items')->filter('payments', function () {
            })->replicate();
        })->getMessage();
    }

    expect($messages[1])->toBe('filter() targets relation path [payments], which is not selected. Select it with copy() or reuse() first.');
    expect($messages[0])->toBe('يستهدف filter() مسار العلاقة [payments] وهو غير محدد. حدده أولًا باستخدام copy() أو reuse().');
    expect($messages[2])->toBe($messages[0]);
});

test('composed parts are translated too', function () {
    $this->app->setLocale('ar');

    $message = $this->assertThrown(InvalidRelationshipPathException::class, function () {
        DeepReplicate::for($this->seedOrder())->copy('missing')->replicate();
    })->getMessage();

    expect($message)->toContain('الدالة missing() غير موجودة');
    expect($message)->not->toContain('does not exist');
});

test('an application override wins', function () {
    $this->app['translator']->addLines(['messages.empty_selection' => 'Pick a relation of :model first.'], 'en', 'deep-replicate');

    $exception = $this->assertThrown(EmptyRelationshipSelectionException::class, function () {
        DeepReplicate::for($this->seedOrder())->replicate();
    });

    expect($exception->getMessage())->toBe('Pick a relation of '.Order::class.' first.');
});

test('both locales define the same keys and placeholders', function () {
    $english = require __DIR__.'/../../resources/lang/en/messages.php';
    $arabic = require __DIR__.'/../../resources/lang/ar/messages.php';

    expect(array_keys($arabic))->toBe(array_keys($english));

    foreach ($english as $key => $line) {
        preg_match_all('/:[a-z_]+/', $line, $expected);
        preg_match_all('/:[a-z_]+/', $arabic[$key], $actual);
        $expected = array_unique($expected[0]);
        $actual = array_unique($actual[0]);
        sort($expected);
        sort($actual);

        expect($actual)->toBe($expected, $key);
    }
});

test('the translations are published under the four tags', function () {
    $normalize = function (string $path): string {
        return str_replace('\\', '/', $path);
    };
    $source = $normalize((string) realpath(__DIR__.'/../../resources/lang'));
    $target = $normalize($this->app->resourcePath('lang/vendor/deep-replicate'));

    foreach (['pharaonic', 'laravel-deep-replicate', 'pharaonic-translations', 'deep-replicate-translations'] as $tag) {
        $paths = ServiceProvider::pathsToPublish(DeepReplicateServiceProvider::class, $tag);

        expect($paths)->toHaveCount(1);
        expect($normalize((string) realpath((string) array_key_first($paths))))->toBe($source);
        expect($normalize((string) array_values($paths)[0]))->toBe($target);
    }
});
