## AI Ready

Deep Replicate is AI ready. It ships [Laravel Boost](https://laravel.com/docs/boost) resources, so the coding agent in your application (Claude Code, Cursor, Codex, Copilot, Gemini CLI, Junie…) knows how to use the package.

### Install

With Laravel Boost in your application, run:

```bash title="Terminal" no-line-numbers
php artisan boost:install
```

Boost finds the package's guideline and skill in `vendor/` and lists Deep Replicate among the packages to add; choose it and the agents you use. After updating the package, refresh them with:

```bash title="Terminal" no-line-numbers
php artisan boost:update
```

Requirements: Laravel 11.45.3 or later. Boost 2 (PHP 8.2+) installs the guideline and the skill; Boost 1 installs the guideline only. Earlier Laravel 11 releases have no Boost.

### What the Agent Learns

| Resource | Loaded | Covers |
| --- | --- | --- |
| Guideline (`resources/boost/guidelines/core.blade.php`) | In every session | The entry points, copy, reuse and skip paths, protected keys, `afterCommit`, and dry runs |
| Skill `deep-replicate-development` | When the agent duplicates models | Every builder and `RelationRule` method, the relation matrix, attributes and keys, pivots, loaded relations and filters, the lifecycle, transactions, results, limits, pitfalls and testing |

:::tip Keep Them Current
Add `@php artisan boost:update --ansi` to your Composer `post-update-cmd` scripts so the agent always matches the installed release.
:::
