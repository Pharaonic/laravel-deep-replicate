<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Tests\Feature;

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\DeepReplicate\DeepReplicateServiceProvider;
use Pharaonic\Laravel\DeepReplicate\Exceptions\EmptyRelationshipSelectionException;
use Pharaonic\Laravel\DeepReplicate\Exceptions\InvalidRelationshipPathException;
use Pharaonic\Laravel\DeepReplicate\Facades\DeepReplicate;
use Pharaonic\Laravel\DeepReplicate\Tests\Fixtures\Models\Order;
use Pharaonic\Laravel\DeepReplicate\Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_messages_are_english_by_default(): void
    {
        $exception = $this->assertThrown(EmptyRelationshipSelectionException::class, function () {
            DeepReplicate::for($this->seedOrder())->replicate();
        });

        $this->assertSame(
            'Deep replication of ['.Order::class.'] needs at least one relation path selected as copy or reuse. '
            .'Skip-only or empty selections are rejected; use Model::replicate() to copy the model alone.',
            $exception->getMessage()
        );
    }

    public function test_messages_follow_the_current_locale_on_every_throw(): void
    {
        $order = $this->seedOrder();
        $messages = [];

        foreach (['ar', 'en', 'ar'] as $locale) {
            $this->app->setLocale($locale);
            $messages[] = $this->assertThrown(InvalidRelationshipPathException::class, function () use ($order) {
                DeepReplicate::for($order)->copy('items')->filter('payments', function () {
                })->replicate();
            })->getMessage();
        }

        $this->assertSame('filter() targets relation path [payments], which is not selected. Select it with copy() or reuse() first.', $messages[1]);
        $this->assertSame('يستهدف filter() مسار العلاقة [payments] وهو غير محدد. حدده أولًا باستخدام copy() أو reuse().', $messages[0]);
        $this->assertSame($messages[0], $messages[2]);
    }

    public function test_composed_parts_are_translated_too(): void
    {
        $this->app->setLocale('ar');

        $message = $this->assertThrown(InvalidRelationshipPathException::class, function () {
            DeepReplicate::for($this->seedOrder())->copy('missing')->replicate();
        })->getMessage();

        $this->assertStringContainsString('الدالة missing() غير موجودة', $message);
        $this->assertStringNotContainsString('does not exist', $message);
    }

    public function test_an_application_override_wins(): void
    {
        $this->app['translator']->addLines(['messages.empty_selection' => 'Pick a relation of :model first.'], 'en', 'deep-replicate');

        $exception = $this->assertThrown(EmptyRelationshipSelectionException::class, function () {
            DeepReplicate::for($this->seedOrder())->replicate();
        });

        $this->assertSame('Pick a relation of '.Order::class.' first.', $exception->getMessage());
    }

    public function test_both_locales_define_the_same_keys_and_placeholders(): void
    {
        $english = require __DIR__.'/../../resources/lang/en/messages.php';
        $arabic = require __DIR__.'/../../resources/lang/ar/messages.php';

        $this->assertSame(array_keys($english), array_keys($arabic));

        foreach ($english as $key => $line) {
            preg_match_all('/:[a-z_]+/', $line, $expected);
            preg_match_all('/:[a-z_]+/', $arabic[$key], $actual);
            $expected = array_unique($expected[0]);
            $actual = array_unique($actual[0]);
            sort($expected);
            sort($actual);

            $this->assertSame($expected, $actual, $key);
        }
    }

    public function test_the_translations_are_published_under_the_four_tags(): void
    {
        $source = realpath(__DIR__.'/../../resources/lang');
        $target = $this->app->resourcePath('lang/vendor/deep-replicate');

        foreach (['pharaonic', 'laravel-deep-replicate', 'pharaonic-translations', 'deep-replicate-translations'] as $tag) {
            $paths = ServiceProvider::pathsToPublish(DeepReplicateServiceProvider::class, $tag);
            $this->assertCount(1, $paths, $tag);
            $this->assertSame($source, realpath((string) array_key_first($paths)), $tag);
            $this->assertSame($target, array_values($paths)[0], $tag);
        }
    }
}
