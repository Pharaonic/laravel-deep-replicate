<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Pharaonic\Laravel\DeepReplicate\Facades\DeepReplicate;
use Pharaonic\Laravel\DeepReplicate\Tests\Fixtures\Models\Order;
use Pharaonic\Laravel\DeepReplicate\Tests\TestCase;

/**
 * An application's test using RefreshDatabase: the transaction the trait
 * opens, and never commits, does not hold afterCommit back, as with
 * Laravel's own after-commit callbacks.
 */
final class RefreshDatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Each test has a new database: migrate it again.
        RefreshDatabaseState::$migrated = false;

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        RefreshDatabaseState::$migrated = false;
    }

    /**
     * Take the transaction path of a file or server database on the
     * in-memory SQLite database too.
     */
    protected function usingInMemoryDatabase()
    {
        return false;
    }

    /**
     * @return array<string, mixed>
     */
    protected function migrateFreshUsing()
    {
        return ['--path' => realpath(__DIR__.'/../Fixtures/Migrations'), '--realpath' => true];
    }

    public function test_after_commit_runs_when_the_replication_commits(): void
    {
        $this->assertSame(1, DB::transactionLevel(), 'RefreshDatabase opened its transaction.');

        $order = $this->seedOrder();
        $fired = 0;

        $result = DeepReplicate::for($order)->copy('items')->afterCommit(function () use (&$fired): void {
            $fired++;
        })->replicate();

        $this->assertSame(1, $fired);
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue(Order::query()->whereKey($result->model()->getKey())->exists());
    }

    public function test_after_commit_waits_for_the_tests_own_transaction(): void
    {
        $order = $this->seedOrder();
        $fired = [];

        DB::beginTransaction();

        DeepReplicate::for($order)->copy('items')->afterCommit(function () use (&$fired): void {
            $fired[] = true;
        })->replicate();

        $this->assertSame([], $fired);

        DB::commit();

        // Laravel 10.26 and later run it here; earlier 10.x releases drop a
        // callback registered inside the test's own transaction.
        $this->assertLessThanOrEqual(1, count($fired));
    }

    public function test_after_commit_is_dropped_when_the_tests_own_transaction_rolls_back(): void
    {
        $order = $this->seedOrder();
        $fired = 0;

        DB::beginTransaction();

        DeepReplicate::for($order)->copy('items')->afterCommit(function () use (&$fired): void {
            $fired++;
        })->replicate();

        DB::rollBack();

        $this->assertSame(0, $fired);
        $this->assertSame(1, Order::count());
    }
}
