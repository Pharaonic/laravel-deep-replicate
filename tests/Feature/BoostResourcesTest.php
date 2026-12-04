<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

const DEEP_REPLICATE_BOOST_ROOT = __DIR__.'/../../resources/boost';

test('the guideline exists and names the skill', function () {
    $guideline = (string) file_get_contents(DEEP_REPLICATE_BOOST_ROOT.'/guidelines/core.blade.php');

    expect($guideline)->toContain('pharaonic/laravel-deep-replicate');
    expect($guideline)->toContain('deep-replicate-development');
    expect(substr_count($guideline, '@endverbatim'))->toBe(substr_count($guideline, '@verbatim'));
});

test('the guideline renders through blade with its code intact', function () {
    // Boost renders guidelines through Blade, with the package's provider loaded.
    $rendered = Blade::render((string) file_get_contents(DEEP_REPLICATE_BOOST_ROOT.'/guidelines/core.blade.php'));

    expect($rendered)->not->toContain('@verbatim');
    expect($rendered)->toContain('use Pharaonic\Laravel\DeepReplicate\Facades\DeepReplicate;');
    expect($rendered)->toContain("->copy('items', 'items.options')");
    expect($rendered)->toContain("->configure('items', fn (RelationRule \$rule) => \$rule->exclude(['external_id']))");
    expect($rendered)->toContain('->afterCommit(fn (ReplicationResult $result) => NotifyOrderCopied::dispatch($result->model()->getKey()))');
    expect($rendered)->toContain("\$plan = \$order->deepReplicate('items.options')->dryRun();");
    expect(substr_count($rendered, '<code-snippet name='))->toBe(3);
});

test('every skill has frontmatter matching its folder', function () {
    $skills = glob(DEEP_REPLICATE_BOOST_ROOT.'/skills/*/SKILL.md') ?: [];

    expect(array_map(function (string $path): string {
        return basename(dirname($path));
    }, $skills))->toBe(['deep-replicate-development']);

    foreach ($skills as $path) {
        $contents = str_replace("\r\n", "\n", (string) file_get_contents($path));
        expect(preg_match('/\A---\n(.*?)\n---\n/s', $contents, $match))->toBe(1);

        $fields = [];

        foreach (explode("\n", $match[1]) as $row) {
            if (preg_match('/^([a-z]+):\s*(.+)$/', $row, $field) === 1) {
                $fields[$field[1]] = $field[2];
            }
        }

        expect($fields['name'] ?? null)->toBe(basename(dirname($path)));
        expect(trim($fields['description'] ?? ''))->not->toBe('');
    }
});

test('the boost resources ship in the package archive', function () {
    $attributes = (string) file_get_contents(__DIR__.'/../../.gitattributes');

    expect($attributes)->not->toContain('/resources');
});
